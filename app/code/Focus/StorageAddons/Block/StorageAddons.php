<?php

declare(strict_types=1);

namespace Focus\StorageAddons\Block;

use Focus\StorageAddons\Helper\StorageData;
use Focus\StorageAddons\Model\AddonsCustomizableOption;
use Magento\Catalog\Block\Product\Context;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Block\Product\View;
use Magento\Catalog\Helper\Product;
use Magento\Catalog\Model\ProductTypes\ConfigInterface;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Customer\Model\Session;
use Magento\Framework\Locale\FormatInterface;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\Stdlib\StringUtils;
use Magento\Framework\Url\EncoderInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Focus\StorageAddons\Helper\StorageData as StorageDataHelper;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\Pricing\Helper\Data as priceHelper;
use Magento\Catalog\Helper\Image as ImageHelper;


/**
 * Class StorageAddons
 *
 * @package Focus\StorageAddons\Block
 */
class StorageAddons extends View
{
    private $sizeAttributevalues;
    private $divanStorageAddonOptionId = null;

    /**
     * @param Context $context
     * @param EncoderInterface $urlEncoder
     * @param \Magento\Framework\Json\EncoderInterface $jsonEncoder
     * @param StringUtils $string
     * @param Product $productHelper
     * @param ConfigInterface $productTypeConfig
     * @param FormatInterface $localeFormat
     * @param Session $customerSession
     * @param ProductRepositoryInterface $productRepository
     * @param PriceCurrencyInterface $priceCurrency
     * @param StorageDataHelper $storageDataHelper
     * @param CollectionFactory $collectionFactory
     * @param SerializerInterface $serializer
     * @param priceHelper $priceHelper
     * @param ImageHelper $imageHelper
     * @param Configurable $configurable
     * @param array $data
     */
    public function __construct(
        Context                                  $context,
        EncoderInterface                         $urlEncoder,
        \Magento\Framework\Json\EncoderInterface $jsonEncoder,
        StringUtils                              $string,
        Product                                  $productHelper,
        ConfigInterface                          $productTypeConfig,
        FormatInterface                          $localeFormat,
        Session                                  $customerSession,
        ProductRepositoryInterface               $productRepository,
        PriceCurrencyInterface                   $priceCurrency,
        private readonly StorageDataHelper       $storageDataHelper,
        private readonly CollectionFactory       $collectionFactory,
        private readonly SerializerInterface     $serializer,
        private readonly priceHelper             $priceHelper,
        private readonly ImageHelper             $imageHelper,
        private readonly Configurable            $configurable,
        array                                    $data = []
    )
    {
        parent::__construct(
            $context,
            $urlEncoder,
            $jsonEncoder,
            $string,
            $productHelper,
            $productTypeConfig,
            $localeFormat,
            $customerSession,
            $productRepository,
            $priceCurrency,
            $data
        );
    }

    /**
     * Check if Storage Addons are allowed on current product attribute set
     *
     * @return bool
     */
    public function canShowStorageAddons(): bool
    {
        $product = $this->getProduct();
        $attributeSetId = $product->getAttributeSetId();
        $attributeSetIdConfigValue = $this->storageDataHelper->getConfigValue(
            StorageDataHelper::STORAGE_ADDON_ALLOWED_ATTRIBUTE_SETS
        );
        $selectedAttributeSets = $attributeSetIdConfigValue ? explode(",", $attributeSetIdConfigValue) : [];

        return in_array($attributeSetId, $selectedAttributeSets) && $this->getDivanStorageAddonOptionId();
    }

    /**
     * Prepare Storage Addons options data
     *
     * @return array
     */
    private function getStorageAddonsOptions(): array
    {
        $addons = [];
        $product = $this->getProduct();
        $productSku = $product->getSku();
        $specialCaseSkus = array_filter(
            array_map('trim', explode(',', $this->storageDataHelper->getConfigValue(StorageData::STORAGE_ADDON_SPECIAL_CASE_SKUS) ?? '')),
            fn($sku) => $sku !== ''
        );
        $ottomanStorageAllowedProductSku = array_filter(
            array_map('trim', explode(',', $this->storageDataHelper->getConfigValue(StorageData::STORAGE_ADDON_OTTOMAN_STORAGE_ALLOWED_PRODUCT_SKUS) ?? '')),
            fn($sku) => $sku !== ''
        );

        foreach ($product->getOptions() as $option) {
            if ($option->getTitle() === StorageDataHelper::STORAGE_ADDON_OPTIONS_TITLE) {
                $optionValues = $option->getValues();
                $this->divanStorageAddonOptionId = $option->getId();
                if ($optionValues) {
                    foreach ($optionValues as $value) {
                        $optionSku = $value->getSku();

                        $isProductMatchingOption = in_array($productSku, $specialCaseSkus);
                        $isSpecialMatchRestricted = in_array($optionSku, AddonsCustomizableOption::SPECIAL_MATCHING_OPTION_CASE_RESTRICTED_STORAGE_ADDON_SKU);
                        $isFourOptionsRestricted  = in_array($optionSku, AddonsCustomizableOption::FOUR_OPTIONS_CASE_RESTRICTED_STORAGE_ADDON_SKU);
                        $isOttomanSku             = in_array($optionSku, AddonsCustomizableOption::OTTOMAN_STORAGE_SKU);
                        $isOttomanNotAllowed      = !empty($ottomanStorageAllowedProductSku) && !in_array($productSku, $ottomanStorageAllowedProductSku);

                        if (
                            ($isProductMatchingOption && $isSpecialMatchRestricted) ||
                            (!$isProductMatchingOption && $isFourOptionsRestricted) ||
                            ($isOttomanSku && $isOttomanNotAllowed)
                        ) {
                            continue;
                        }

                        $size = $this->getSizeFromTitle($value->getTitle());
                        $sizeCode = $this->getSizeCode($size);
                        $optionPrice = $value->getPrice();
                        $optionData = [
                            'value_id'                       => $value->getId(),
                            'option_id'                      => $this->divanStorageAddonOptionId,
                            'size'                           => $size,
                            'size_code'                      => $sizeCode,
                            'title'                          => $value->getTitle(),
                            'sku'                            => $value->getSku(),
                            'option_price'                   => $optionPrice,
                            'option_price_formatted'         => $this->priceHelper->currency($optionPrice, true, false),
                            'option_price_regular'           => $optionPrice * 2,
                            'option_price_regular_formatted' => $this->priceHelper->currency($optionPrice * 2, true, false),
                        ];
                        $addons[] = $optionData;
                    }
                }
            }
        }
        return $addons;
    }

    /**
     * @param $size
     * @return string
     */
    public function getSizeCode($size): string
    {
        $code = '';
        $sizeAttributeValues = $this->getSizeAttributeValues();

        foreach ($sizeAttributeValues as $key => $value) {
            if (str_contains($value, 'Kingsize')) {
                $value = str_replace('Kingsize', 'King Size', $value);
                $value = trim($value);
            }

            if (str_contains($value, 'KIngsize')) {
                $value = str_replace('KIngsize', 'King Size', $value);
                $value = trim($value);
            }
            if ($value == $size) {
                $code = (string)$key;
                break;
            }
        }

        return $code;
    }


    /**
     * @return array
     */
    private function getSizeAttributeValues(): array
    {
        if (!$this->sizeAttributevalues) {
            try {
                $this->sizeAttributevalues = $this->storageDataHelper->getAttributeOptions('divan_size');
            } catch (\Exception $e) {
                $this->sizeAttributevalues = [];
            }
        }

        return $this->sizeAttributevalues;
    }

    /**
     * @return array
     */
    private function getStorageAddonsProducts(): array
    {
        $collection = $this->collectionFactory->create();
        $collection->setFlag('has_stock_status_filter', false);
        $collection->addAttributeToSelect(['name', 'thumbnail', 'price', 'special_price'])
            ->addAttributeToFilter('type_id', ['eq' => 'configurable'])
            ->addAttributeToFilter('is_storage_addon', 1);

        $addonsParentProduct = $collection->getFirstItem();
        $childProducts = [];
        if ($addonsParentProduct) {
            $childProductsCollection = $this->configurable->getUsedProductCollection($addonsParentProduct);
            $childProductsCollection->setFlag('has_stock_status_filter', true)
                ->addAttributeToSelect(['name', 'regular_price', 'special_price', 'thumbnail', 'image', 'price', 'addons_image']);
            $childProducts = array_values($childProductsCollection->getItems());
        }

        return $childProducts;
    }


    /**
     * Getting data of products used in addons options
     *
     * @return array
     */
    public function getStorageAddonsProductData()
    {
        $addonsProducts = $this->getStorageAddonsProducts();
        $data = [];

        /** Get the most popular configuration */
        $selectedConfigurableProducts = $this->storageDataHelper->getPopularAddonProductIds();
        $mostPopularText = $this->storageDataHelper->getPopularAddonText();
        foreach ($addonsProducts as $item) {
            $mostPopular = null;
            /** Check if this child product is in the selected list */
            if (!empty($selectedConfigurableProducts) && in_array((int)$item->getId(), $selectedConfigurableProducts, true) && $mostPopularText) {
                $mostPopular = $mostPopularText;
            }

            $data[substr($item->getSku(), 0, 2)][substr($item->getSku(), 2, 2)] = [
                'name' => $item->getName(),
                'regular_price' => $item->getPrice(),
                'regular_price_formatted' => $this->priceHelper->currency($item->getPrice(), true, false),
                'special_price' => $this->getSpecialPrice($item),
                'special_price_formatted' => $this->getSpecialPrice($item, true),
                'image' => $this->getAddonProductImage($item),
                'most_popular' => $mostPopular,
            ];
        }
        return $data;
    }

    /**
     * Get a special price and return null for a special price if price and special price are the same
     *
     * @param $product \Magento\Catalog\Model\Product
     * @param bool $formatted
     * @return float|null|string
     */
    private function getSpecialPrice($product, bool $formatted = false): float|string|null
    {
        $specialPrice = ($product->getSpecialPrice() != $product->getPrice()) ?
            $product->getSpecialPrice() : null;

        if ($specialPrice !== null && $formatted) {
            $specialPrice = $this->priceHelper->currency($specialPrice, true, false);
        }

        return $specialPrice;
    }

    /**
     * Get addon product image using addons_image role if available, fallback to thumbnail
     *
     * @param \Magento\Catalog\Model\Product $product
     * @return string
     */
    private function getAddonProductImage($product): string
    {
        $addonsImage = $product->getData('addons_image');
        $imageFile = ($addonsImage && $addonsImage !== 'no_selection') ? $addonsImage : $product->getThumbnail();

        return $this->imageHelper->init($product, 'category_page_list')->setImageFile($imageFile)->getUrl();
    }

    /**
     * Get serialized data for storage addon UI component
     *
     * @return bool|string
     */
    public function getSerializedStorageAddonsOptions()
    {
        $options = $this->getStorageAddonsOptions();
        $productsData = $this->getStorageAddonsProductData();

        foreach ($options as &$option) {
            if (isset($productsData[$option['sku']][$option['size_code']])) {
                $option['image'] = $productsData[$option['sku']][$option['size_code']]['image'];
                $option['regular_price'] = $productsData[$option['sku']][$option['size_code']]['regular_price'];
                $option['regular_price_formatted'] = $productsData[$option['sku']][$option['size_code']]['regular_price_formatted'];
                $option['special_price'] = $productsData[$option['sku']][$option['size_code']]['special_price'];
                $option['special_price_formatted'] = $productsData[$option['sku']][$option['size_code']]['special_price_formatted'];
                $option['most_popular'] = $productsData[$option['sku']][$option['size_code']]['most_popular'] ?? null;
            }
        }

        return $this->serializer->serialize($options);
    }

    /**
     * Get Size value from option title value
     *
     * @param $title
     * @return string
     */
    public function getSizeFromTitle($title): string
    {
        if (empty($title)) {
            return "";
        }
        $parts = explode("-", $title);
        if (count($parts) > 0) {
            return trim($parts[0]);
        }
        return "";
    }

    /**
     * Get divan storage option id if storage addons are added to current product
     *
     * @return mixed|null
     */
    public function getDivanStorageAddonOptionId()
    {
        if (!$this->divanStorageAddonOptionId) {
            $product = $this->getProduct();
            foreach ($product->getOptions() as $option) {

                if ($option->getTitle() === StorageDataHelper::STORAGE_ADDON_OPTIONS_TITLE) {
                    $this->divanStorageAddonOptionId = $option->getId();
                    break;
                }
            }
        }

        return $this->divanStorageAddonOptionId;
    }
}
