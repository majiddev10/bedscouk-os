<?php

declare(strict_types=1);

namespace FocusHyva\QuickCart\Plugin\Checkout\CustomerData;

use FocusHyva\QuickCart\Helper\Data as QuickCartHelper;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Checkout\CustomerData\DefaultItem;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Psr\Log\LoggerInterface;

class DefaultItemPlugin
{
    /** @var array<int, \Magento\Catalog\Model\Product|null> */
    private array $childProductCache = [];

    public function __construct(
        private readonly QuickCartHelper $helper,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly CategoryRepositoryInterface $categoryRepository,
        private readonly CategoryCollectionFactory $categoryCollectionFactory,
        private readonly Configurable $configurable,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly CheckoutSession $checkoutSession,
        private readonly LoggerInterface $logger,
    ) {}

    public function afterGetItemData(DefaultItem $subject, array $result): array
    {
        if (!$this->helper->isEnabled()) {
            return $result;
        }

        // Feature A: Category name
        if ($this->helper->isCategoryNameEnabled() && !array_key_exists('category_name', $result)) {
            $result = $this->addCategoryName($result);
        }

        // Feature D: Discounted price
        if ($this->helper->isDiscountedPriceEnabled()) {
            $result = $this->addPriceData($result);
        }

        return $result;
    }

    private function addCategoryName(array $result): array
    {
        try {
            $product = $this->productRepository->getById((int) $result['product_id']);
            $productSku = $result['product_sku'];

            // Normalize SKU for configurables (strip -S1, -S2, -OS suffixes)
            if ($product->getTypeId() !== 'simple' && str_contains($productSku, '-')) {
                $parts = explode('-', $productSku);
                $lastPart = trim(end($parts));
                if ((preg_match('/^S\d$/', $lastPart) || $lastPart === 'OS') && count($parts) > 1) {
                    $productSku = trim(prev($parts));
                } else {
                    $productSku = $lastPart;
                }
            }

            // Load product by normalized SKU if it's not a size suffix
            if (!preg_match('/^S\d$/', $productSku) && $productSku !== $result['product_sku']) {
                try {
                    $product = $this->productRepository->get($productSku);
                } catch (NoSuchEntityException) {
                    // keep original product
                }
            }

            $categoryName = '';
            if ($product->getTypeId() === 'simple') {
                $parentIds = $this->configurable->getParentIdsByChild((int) $product->getId());
                if (!empty($parentIds)) {
                    try {
                        $parentProduct = $this->productRepository->getById((int) reset($parentIds));
                        $categoryName = $this->getCategoryName($parentProduct->getCategoryIds());
                    } catch (NoSuchEntityException) {
                        $categoryName = $this->getCategoryName($product->getCategoryIds());
                    }
                } else {
                    $categoryName = $this->getCategoryName($product->getCategoryIds());
                }
            } else {
                $categoryName = $this->getCategoryName($product->getCategoryIds());
            }

            $result['category_name'] = $categoryName;
        } catch (NoSuchEntityException $e) {
            $this->logger->critical('FocusHyva_QuickCart: Product not found: ' . $e->getMessage());
            $result['category_name'] = '';
        } catch (\Exception $e) {
            $this->logger->critical('FocusHyva_QuickCart: Error adding category name: ' . $e->getMessage());
            $result['category_name'] = '';
        }

        return $result;
    }

    private function getCategoryName(array $categoryIds): string
    {
        if (empty($categoryIds)) {
            return '';
        }

        $deepestLevel = 0;
        $deepestCategoryId = null;

        try {
            $categories = $this->categoryCollectionFactory->create()
                ->addFieldToFilter('entity_id', ['in' => $categoryIds])
                ->addAttributeToFilter('is_active', 1);

            foreach ($categories as $category) {
                $pathIds = explode('/', (string) $category->getPath());
                $currentLevel = count($pathIds) - 1;
                if ($currentLevel > $deepestLevel) {
                    $deepestLevel = $currentLevel;
                    $deepestCategoryId = (int) end($pathIds);
                }
            }

            if ($deepestCategoryId) {
                return (string) $this->categoryRepository->get($deepestCategoryId)->getName();
            }
        } catch (\Exception $e) {
            $this->logger->critical('FocusHyva_QuickCart: Error retrieving category: ' . $e->getMessage());
        }

        return '';
    }

    private function addPriceData(array $result): array
    {
        $result['has_special_price'] = false;
        $result['regular_price_formatted'] = '';
        $result['final_price_formatted'] = '';

        try {
            $quote     = $this->checkoutSession->getQuote();
            $quoteItem = $quote->getItemById((int) $result['item_id']);

            if (!$quoteItem) {
                return $result;
            }

            // quote_item.price = the catalog price applied to this item (special price if active).
            // NOTE: quote_item has no original_price column, so getOriginalPrice() always returns null.
            // We must use the product's own catalog pricing to detect regular vs special price.
            $quoteItemPrice = (float) $quoteItem->getPrice();

            if ($quoteItemPrice <= 0) {
                return $result;
            }

            // For configurables the parent product's getPrice()/getFinalPrice() returns the
            // minimum across all children, not the selected child. Find the actual child product.
            $product = $this->getPricingProduct($quoteItem, $quote);

            if (!$product) {
                $result['final_price_formatted'] = $this->priceCurrency->format($quoteItemPrice, false);
                return $result;
            }

            // Catalog prices (no options, no custom surcharges)
            $catalogRegular = (float) $product->getPrice();
            $catalogFinal   = (float) $product->getFinalPrice(1);

            // Any option surcharge (mattress addon, storage addon, etc.) sits on top of the
            // catalog final price inside the quote item price.
            $optionDelta = max(0.0, $quoteItemPrice - $catalogFinal);

            $regularWithOption = $catalogRegular + $optionDelta;
            $finalWithOption   = $quoteItemPrice; // catalogFinal + optionDelta

            // Always expose the final price so the template never falls back to raw product_price HTML.
            $result['final_price_formatted'] = $this->priceCurrency->format($finalWithOption, false);

            if ($catalogRegular > 0 && $catalogFinal > 0 && $catalogFinal < $catalogRegular) {
                $result['has_special_price']      = true;
                $result['regular_price_formatted'] = $this->priceCurrency->format($regularWithOption, false);
            }
        } catch (\Exception $e) {
            $this->logger->critical('FocusHyva_QuickCart: Error adding price data: ' . $e->getMessage());
        }

        return $result;
    }

    private function getPricingProduct(
        \Magento\Quote\Model\Quote\Item $quoteItem,
        \Magento\Quote\Model\Quote $quote
    ): ?\Magento\Catalog\Model\Product {
        if ($quoteItem->getProductType() !== Configurable::TYPE_CODE) {
            return $quoteItem->getProduct();
        }

        $itemId = (int) $quoteItem->getId();
        if (array_key_exists($itemId, $this->childProductCache)) {
            return $this->childProductCache[$itemId];
        }

        // Find the selected simple child — its product holds the correct catalog prices.
        foreach ($quote->getAllItems() as $item) {
            if ((int) $item->getParentItemId() === $itemId) {
                return $this->childProductCache[$itemId] = $item->getProduct();
            }
        }

        return $this->childProductCache[$itemId] = $quoteItem->getProduct();
    }
}
