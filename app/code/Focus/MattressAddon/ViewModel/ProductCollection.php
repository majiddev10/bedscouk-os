<?php

declare(strict_types=1);

namespace Focus\MattressAddon\ViewModel;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Eav\Api\AttributeSetRepositoryInterface;
use Focus\MattressAddon\Helper\Data;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\UrlInterface;

/**
 * @ProductCollection
 */
class ProductCollection implements ArgumentInterface
{
    private const DIVAN_ATTRIBUTE_SETS = [
        'divan beds',
        'divan set 1',
        'divan set 2',
        'divan set 3',
        'divan set 4',
        'divan set 5',
    ];

    /**
     * @var AttributeSetRepositoryInterface
     */
    private AttributeSetRepositoryInterface $attributeSet;

    /**
     * @var Data
     */
    private Data $helperData;

    /**
     * @var Configurable
     */
    private Configurable $configurable;

    /**
     * @var UrlInterface
     */
    private UrlInterface $urlBuilder;

    /**
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;

    /**
     * @var array
     */
    private array $productCache = [];

    /**
     * @param AttributeSetRepositoryInterface $attributeSet
     * @param Data $helperData
     * @param Configurable $configurable
     * @param UrlInterface $urlBuilder
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        AttributeSetRepositoryInterface $attributeSet,
        Data                            $helperData,
        Configurable                    $configurable,
        UrlInterface                    $urlBuilder,
        ProductRepositoryInterface      $productRepository
    )
    {
        $this->attributeSet = $attributeSet;
        $this->configurable = $configurable;
        $this->urlBuilder = $urlBuilder;
        $this->productRepository = $productRepository;
        $this->helperData = $helperData;
    }

    /**
     * @return array
     */
    public function getDivanSelectedAttributeSets(): array
    {
        $selectedAttributeSets = '';

        $attributeSets = $this->helperData->getDivansConfig('attributeSets');

        if ($attributeSets) {
            $selectedAttributeSets = explode(",", $attributeSets);
        }

        return $selectedAttributeSets;
    }

    /**
     * @return array
     */
    public function getFabricBedsSelectedAttributeSets(): array
    {
        $selectedAttributeSets = '';

        $attributeSets = $this->helperData->getFabricBedsConfig('attributeSets');

        if ($attributeSets) {
            $selectedAttributeSets = explode(",", $attributeSets);
        }

        return $selectedAttributeSets;
    }

    /**
     *
     * @param $product
     * @return string
     */
    public function getMattressAddonOptionId($product): string
    {
        foreach ($product->getOptions() as $option) {
            if ($option->getTitle() === 'Mattress Addon') {
                return $option->getId();
            }
        }

        return '';
    }

    /**
     * @param $attributeSetName
     * @return string
     */
    public function getAddonSaveText($attributeSetName): string
    {
        return $this->getAddonConfig($attributeSetName, 'saveText');
    }

    /**
     * @param string $attributeSetName
     * @param string $key
     * @return string
     */
    private function getAddonConfig(string $attributeSetName, string $key): string
    {
        $attributeSetName = strtolower($attributeSetName);

        if (in_array($attributeSetName, self::DIVAN_ATTRIBUTE_SETS, true)) {
            return (string)$this->helperData->getDivansConfig($key);
        }

        if ($attributeSetName === 'fabric beds') {
            return (string)$this->helperData->getFabricBedsConfig($key);
        }

        return '';
    }

    /**
     * @param $attributeSetName
     * @return string
     */
    public function getAddonDescription($attributeSetName): string
    {
        return $this->getAddonConfig($attributeSetName, 'addonDescription');
    }

    /**
     * @throws NoSuchEntityException
     */
    public function getAddonProducts(ProductInterface $product): array
    {
        $divanSizes = [];

        $configurableProductOptions = $product->getExtensionAttributes()->getConfigurableProductOptions();

        foreach ($configurableProductOptions as $configurableProductOption) {
            if (strtolower($configurableProductOption->getProductAttribute()->getAttributeCode()) === 'divan_size' || strtolower($configurableProductOption->getProductAttribute()->getAttributeCode()) === 'size') {
                foreach ($configurableProductOption->getOptions() as $option) {
                    $optionLabel = trim($option['label']);

                    $optionLabel = str_replace(
                        ['Kingsize', 'KIngsize'],
                        'King Size',
                        $optionLabel
                    );

                    $divanSizes[] = $optionLabel;
                }
            }
        }

        $addonsArray = [];

        foreach ($product->getOptions() as $option) {
            if ($option->getTitle() === 'Mattress Addon') {
                foreach ($option->getValues() as $value) {
                    $addonsArray[] = [
                        'value_id' => $value->getId(),
                        'title' => $value->getDefaultTitle(),
                        'sku' => $value->getSku(),
                        'price' => (float)$value->getPrice()
                    ];
                }
            }
        }

        $simpleProducts = [];

        foreach ($divanSizes as $divanSize) {
            foreach ($addonsArray as $addon) {
                $addonTitleParts = explode('-', $addon['title']);
                $addonSizeLabel = trim($addonTitleParts[0]);

                if ($addonSizeLabel !== $divanSize) {
                    continue;
                }

                $addonProduct = $this->getProductBySku($addon['sku']);
                $addonParentIds = $this->configurable->getParentIdsByChild($addonProduct->getId());
                if (!$addonParentIds) {
                    continue;
                }
                $addonParentProduct = $this->getProductById((int)$addonParentIds[0]);

                // Skip if mattress addon is not enabled
                if (!$addonParentProduct->getData('is_mattress_addon')) {
                    continue;
                }

                // Skip if out of stock
                if ($addonProduct->getExtensionAttributes()->getStockItem()->getQty() < 1) {
                    continue;
                }

                // Prepare images
                $addonsImage = $addonProduct->getData('addons_image');
                $addonImg = ($addonsImage && $addonsImage !== 'no_selection') ? $addonsImage : $addonProduct->getThumbnail();

                if ($addonImg && $addonImg !== 'no_selection') {
                    $addonImage = $this->urlBuilder->getBaseUrl(UrlInterface::URL_TYPE_MEDIA)
                        . 'media/catalog/product' . $addonImg;
                } else {
                    $parentAddonsImage = $addonParentProduct->getData('addons_image');
                    $parentImg = ($parentAddonsImage && $parentAddonsImage !== 'no_selection') ? $parentAddonsImage : $addonParentProduct->getThumbnail();
                    $addonImage = $this->urlBuilder->getBaseUrl(UrlInterface::URL_TYPE_MEDIA)
                        . 'media/catalog/product' . $parentImg;
                }

                $popupImg = $addonProduct->getThumbnail();
                if ($popupImg && $popupImg !== 'no_selection') {
                    $popupImage = $this->urlBuilder->getBaseUrl(UrlInterface::URL_TYPE_MEDIA)
                        . 'media/catalog/product' . $popupImg;
                } else {
                    $popupImage = $this->urlBuilder->getBaseUrl(UrlInterface::URL_TYPE_MEDIA)
                        . 'media/catalog/product' . $addonParentProduct->getThumbnail();
                }

                // Prices & savings
                $regularPrice = $addon['price'] * 2;
                $specialPrice = $addon['price'];
                $save = round((($regularPrice - $specialPrice) / $regularPrice) * 100, 2);

                $simpleProducts[$divanSize][$addonProduct->getId()] = [
                    'name' => $addon['title'],
                    'sku' => $addonProduct->getSku(),
                    'value' => $addon['value_id'],
                    'parent_id' => $addonParentProduct->getId(),
                    'simple_id' => $addonProduct->getId(),
                    'regular_price' => $regularPrice,
                    'special_price' => $specialPrice,
                    'save' => $save,
                    'image' => $addonImage,
                    'popup_image' => $popupImage,
                    'reasons_to_buy' => $addonParentProduct->getData('reasons_to_buy') ?? '',
                    'night_ribbon' => ''
                ];
            }
        }

        $attributeSetId = $product->getAttributeSetId();
        $attributeSetName = $this->attributeSet->get($attributeSetId)->getAttributeSetName();

        // Assign the most popular, free trial text and sort products
        if (in_array(strtolower($attributeSetName), self::DIVAN_ATTRIBUTE_SETS, true)) {
            $simpleProducts = $this->assignFreeTrialText(
                $simpleProducts,
                $this->helperData->getDivansConfig('divanFreeTrialProducts')
            );

            $simpleProducts = $this->assignMostPopularAndSort(
                $simpleProducts,
                $this->helperData->getDivansConfig('configurableProduct'),
                $this->helperData->getDivansConfig('popularText'),
                $this->helperData->getDivansConfig('divansSortOrderSku')
            );

        } elseif (strtolower($attributeSetName) === 'fabric beds') {
            $simpleProducts = $this->assignFreeTrialText(
                $simpleProducts,
                $this->helperData->getFabricBedsConfig('FabricBedsFreeTrialProducts')
            );

            $simpleProducts = $this->assignMostPopularAndSort(
                $simpleProducts,
                $this->helperData->getFabricBedsConfig('configurableProduct'),
                $this->helperData->getFabricBedsConfig('popularText'),
                $this->helperData->getFabricBedsConfig('fabricBedsSortOrderSku')
            );
        }

        return $simpleProducts;
    }

    /**
     * @param string $sku
     * @return ProductInterface
     * @throws NoSuchEntityException
     */
    private function getProductBySku(string $sku)
    {
        return $this->productCache[$sku]
            ??= $this->productRepository->get($sku);

    }

    /**
     * @param int $id
     * @return ProductInterface
     * @throws NoSuchEntityException
     */
    private function getProductById(int $id)
    {
        return $this->productCache[$id]
            ??= $this->productRepository->getById($id);
    }

    /**
     * @throws NoSuchEntityException
     */
    public function getAttributeSetName($attributeSetId): string
    {
        return $this->attributeSet->get($attributeSetId)->getAttributeSetName();
    }

    /**
     * @throws NoSuchEntityException
     */
    private function assignMostPopularAndSort(array $simpleProducts, $configurableProducts, $mostPopular, $sortSkuString): array
    {
        if (!is_array($configurableProducts)) {
            $configurableProducts = explode(',', $configurableProducts);
        }
        $sortSkus = array_map('trim', explode(',', (string)$sortSkuString));

        foreach ($configurableProducts as $configurableProductId) {
            $configurableProduct = $this->productRepository->getById($configurableProductId);
            if ($configurableProduct->getTypeId() !== Configurable::TYPE_CODE) continue;

            $childProducts = $this->configurable->getUsedProducts($configurableProduct);

            $addonSkuMap = [];

            foreach ($simpleProducts as &$addons) {
                foreach ($addons as &$addon) {
                    $addonSkuMap[$addon['sku']] = &$addon;
                }
            }

            foreach ($childProducts as $childProduct) {
                if (isset($addonSkuMap[$childProduct->getSku()])) {
                    $addonSkuMap[$childProduct->getSku()]['most_popular'] = $mostPopular;
                }
            }

        }

        return $this->sortProductsBySkus($simpleProducts, $sortSkus);
    }

    /**
     * Assign free trial text from MAIN configurable product attribute
     * and apply it to all its child addons at runtime.
     *
     * @param array $simpleProducts
     * @param string|array|null $configurableProducts
     * @return array
     */
    private function assignFreeTrialText(array $simpleProducts, $configurableProducts): array
    {
        if (!$configurableProducts) {
            return $simpleProducts;
        }

        if (!is_array($configurableProducts)) {
            $configurableProducts = explode(',', (string)$configurableProducts);
        }

        /**
         * Build SKU lookup once (performance)
         */
        $addonSkuMap = [];

        foreach ($simpleProducts as &$addons) {
            foreach ($addons as &$addon) {
                if (isset($addon['sku'])) {
                    $addonSkuMap[$addon['sku']] = &$addon;
                }
            }
        }

        foreach ($configurableProducts as $configurableProductId) {

            if (!$configurableProductId) {
                continue;
            }

            try {
                $configurableProduct = $this->productRepository->getById(
                    (int)$configurableProductId
                );
            } catch (NoSuchEntityException $e) {
                continue;
            }

            if ($configurableProduct->getTypeId() !== Configurable::TYPE_CODE) {
                continue;
            }

            $freeTrialText = $configurableProduct->getData('night_trials');

            /**
             * Skip empty or "None"
             */
            if (
                !$freeTrialText
            ) {
                continue;
            }

            /**
             * Assign to all child products
             */
            $childProducts = $this->configurable
                ->getUsedProducts($configurableProduct);

            foreach ($childProducts as $childProduct) {

                $sku = $childProduct->getSku();

                if (isset($addonSkuMap[$sku])) {
                    $addonSkuMap[$sku]['night_ribbon'] = $freeTrialText;
                }
            }
        }

        return $simpleProducts;
    }

    /**
     * @param array $products
     * @param array $skuOrder
     * @return array
     * @throws NoSuchEntityException
     */
    private function sortProductsBySkus(array $products, array $skuOrder): array
    {
        $sortedProducts = [];

        foreach ($products as $divanSize => $addons) {
            $sortedAddons = [];

            // First, add products in the order of $skuOrder
            foreach ($skuOrder as $sku) {
                foreach ($addons as $addon) {
                    $parentProduct = $this->getProductById((int)$addon['parent_id']);
                    if ($parentProduct->getSku() === $sku) {
                        $sortedAddons[] = $addon;
                    }
                }
            }

            // Then, add any remaining products that were not in $skuOrder
            foreach ($addons as $addon) {
                $parentProduct = $this->getProductById((int)$addon['parent_id']);
                if (!in_array($parentProduct->getSku(), $skuOrder)) {
                    $sortedAddons[] = $addon;
                }
            }

            $sortedProducts[$divanSize] = $sortedAddons;
        }

        return $sortedProducts;
    }
}
