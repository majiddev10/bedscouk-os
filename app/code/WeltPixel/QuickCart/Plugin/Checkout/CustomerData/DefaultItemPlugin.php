<?php

declare(strict_types=1);

namespace WeltPixel\QuickCart\Plugin\Checkout\CustomerData;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Psr\Log\LoggerInterface;

class DefaultItemPlugin
{
    private ProductRepositoryInterface $productRepository;
    private CategoryRepositoryInterface $categoryRepository;
    private Configurable $configurable;

    private CategoryCollectionFactory $categoryCollectionFactory;
    private LoggerInterface $logger;


    /**
     * @param ProductRepositoryInterface $productRepository
     * @param CategoryRepositoryInterface $categoryRepository
     * @param Configurable $configurable
     * @param LoggerInterface $logger
     * @param CategoryCollectionFactory $categoryCollectionFactory
     */
    public function __construct(
        ProductRepositoryInterface   $productRepository,
        CategoryRepositoryInterface  $categoryRepository,
        Configurable                 $configurable,
        LoggerInterface              $logger,
        CategoryCollectionFactory    $categoryCollectionFactory,
    )
    {
        $this->productRepository = $productRepository;
        $this->categoryRepository = $categoryRepository;
        $this->configurable = $configurable;
        $this->categoryCollectionFactory = $categoryCollectionFactory;
        $this->logger = $logger;
    }

    public function afterGetItemData(\Magento\Checkout\CustomerData\DefaultItem $subject, $result)
    {
        try {

            $productSku = $result['product_sku'];
            $product = $this->productRepository->getById($result['product_id']);
            if (($product->getTypeId() !== 'simple') && str_contains($productSku, '-')) {
                $productSku = explode('-', $result['product_sku']);
                $lastSku = trim(end($productSku));
                if ((preg_match('/^S\d$/', $lastSku) || $lastSku === 'OS') && count($productSku) > 1) {
                    $productSku = trim(prev($productSku));
                } else {
                    $productSku = $lastSku;
                }

                $result['product_sku'] = $productSku;
            }
            if (!preg_match('/^S\d$/', $productSku)) {
                $product = $this->productRepository->get($productSku);
            }
        } catch (NoSuchEntityException $e) {
            $this->logger->critical('Product not found for SKU: ' . $result['product_sku'] . '. Error: ' . $e->getMessage());
            return $result;
        }

        $categoryName = '';
        if ($product && $product->getTypeId() === 'simple') {
            $parentIds = $this->configurable->getParentIdsByChild((int)$product->getId());
            if (!empty($parentIds)) {
                try {
                    $parentProduct = $this->productRepository->getById(reset($parentIds));
                    if ($parentProduct) {
                        $categoryIds = $parentProduct->getCategoryIds();
                        $categoryName = $this->getCategoryName($categoryIds);
                    }
                } catch (NoSuchEntityException $e) {
                    $this->logger->critical('Parent product not found for ID: ' . reset($parentIds) . '. Error: ' . $e->getMessage());
                }
            } else {
                $categoryIds = $product->getCategoryIds();
                $categoryName = $this->getCategoryName($categoryIds);
            }
        } elseif ($product) {
            $categoryIds = $product->getCategoryIds();
            $categoryName = $this->getCategoryName($categoryIds);
        }

        $result['category_name'] = $categoryName;
        return $result;
    }

    private function getCategoryName($categoryIds): string
    {
        if (empty($categoryIds)) {
            return '';
        }

        $deepestCategoryName = '';
        $deepestLevel = 0;
        $deepestCategoryId = null;

        try {
            $categories = $this->categoryCollectionFactory->create()
                ->addFieldToFilter('entity_id', ['in' => $categoryIds])
                ->addAttributeToFilter('is_active', 1);

            foreach ($categories as $category) {
                $categoryPath = $category->getPath();
                $pathIds = explode('/', $categoryPath);
                $currentLevel = count($pathIds) - 1;
                if ($currentLevel > $deepestLevel) {
                    $deepestLevel = $currentLevel;
                    $deepestCategoryId = end($pathIds);
                }
            }

            if ($deepestCategoryId) {
                $category = $this->categoryRepository->get($deepestCategoryId);
                $deepestCategoryName = $category->getName();
            }
        } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
            $this->logger->critical('Category not found for ID: ' . $deepestCategoryId . '. Error: ' . $e->getMessage());
        } catch (\Exception $e) {
            $this->logger->critical('Error retrieving category data. Error: ' . $e->getMessage());
        }

        return $deepestCategoryName ?: '';
    }
}
