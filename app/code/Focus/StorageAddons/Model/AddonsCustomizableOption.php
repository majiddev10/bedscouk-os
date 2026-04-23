<?php

declare(strict_types=1);

namespace Focus\StorageAddons\Model;

use Magento\Catalog\Api\ProductCustomOptionRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\OptionFactory;
use Focus\StorageAddons\Helper\StorageData;
use Psr\Log\LoggerInterface;

/**
 * Class AddonsCustomizableOption
 *
 * @package Focus\StorageAddons\Model
 */
class AddonsCustomizableOption
{
    const SPECIAL_MATCHING_OPTION_CASE_RESTRICTED_STORAGE_ADDON_SKU = ['S2', 'S3'];
    const FOUR_OPTIONS_CASE_RESTRICTED_STORAGE_ADDON_SKU = ['S4', 'S5'];
    const OTTOMAN_STORAGE_SKU = ['OS'];

    /**
     * @param ProductCustomOptionRepositoryInterface $optionRepository
     * @param ProductRepositoryInterface $productRepository
     * @param CollectionFactory $collectionFactory
     * @param StorageData $storageDataHelper
     * @param OptionFactory $optionFactory
     * @param Configurable $configurable
     * @param LoggerInterface $logger
     */
    public function __construct(
        private readonly ProductCustomOptionRepositoryInterface $optionRepository,
        private readonly ProductRepositoryInterface             $productRepository,
        private readonly CollectionFactory                      $collectionFactory,
        private readonly StorageData                            $storageDataHelper,
        private readonly OptionFactory                          $optionFactory,
        private readonly Configurable                           $configurable,
        private readonly LoggerInterface                        $logger,
    )
    {
    }

    /**
     * @param bool $isCommand
     * @param $output
     * @return void
     */
    public function addAddonsAsCustomisableOption(bool $isCommand = false, &$output = null): void
    {
        $addonsProducts = $this->getStorageAddonsProducts();

        if (!empty($addonsProducts)) {
            $configurableProduct = $this->getConfigurableProductForStorageAddons();
            if ($configurableProduct) {
                $options = [];
                try {
                    $divanSizeAttributeOptions = $this->storageDataHelper->getAttributeOptions('divan_size', true);
                    $divanStorageAttributeOptions = $this->storageDataHelper->getAttributeOptions('divan_storage', true);
                } catch (\Exception $e) {
                    $this->logger->error("One of the attributes 'divan_size' or 'divan_storage' is not found.");
                    $this->logger->error($e->getMessage());
                }

                foreach ($addonsProducts as $key => $product) {

                    if (!preg_match('/^(S\d+A\d+|OSA\d+)$/', $product->getSku())) {
                        $this->logger->error("Storage Addon product sku ({$product->getSku()}) is not valid: It should be in this format S_A_ or OSA_, _ can be any number. e.g S2A5, OSA2");
                        continue;
                    }

                    $options[] = [
                        'title' => $this->extractOptionTitle($product->getSku(), $divanSizeAttributeOptions ?? [], $divanStorageAttributeOptions ?? []),
                        'price' => $product->getSpecialPrice() ? $product->getSpecialPrice() : $product->getPrice(),
                        'price_type' => "fixed",
                        'sku' => substr($product->getSku(), 0, 2),
                        'is_delete' => 0,
                        'sort_order' => $key + 1,
                    ];
                }

                $specialCaseSkus = array_filter(
                    array_map('trim', explode(',', $this->storageDataHelper->getConfigValue(StorageData::STORAGE_ADDON_SPECIAL_CASE_SKUS) ?? '')),
                    fn($sku) => $sku !== ''
                );
                $ottomanStorageAllowedProductSku = array_filter(
                    array_map('trim', explode(',', $this->storageDataHelper->getConfigValue(StorageData::STORAGE_ADDON_OTTOMAN_STORAGE_ALLOWED_PRODUCT_SKUS) ?? '')),
                    fn($sku) => $sku !== ''
                );

                foreach ($configurableProduct as $product) {
                    if ($product->getData('is_storage_addon')) {
                        continue;
                    }

                    if (in_array($product->getSku(), $specialCaseSkus)) {
                        $addonOptions = array_filter($options, function ($option) {
                            return !in_array($option['sku'], self::SPECIAL_MATCHING_OPTION_CASE_RESTRICTED_STORAGE_ADDON_SKU);
                        });
                    } else {
                        $addonOptions = array_filter($options, function ($option) {
                            return !in_array($option['sku'], self::FOUR_OPTIONS_CASE_RESTRICTED_STORAGE_ADDON_SKU);
                        });
                    }

                    //Remove Ottoman storage if OS is allowed only on specific products
                    if (!empty($ottomanStorageAllowedProductSku) && !in_array($product->getSku(), $ottomanStorageAllowedProductSku)) {
                        $addonOptions = array_filter($addonOptions, function ($option) {
                            return !in_array($option['sku'], self::OTTOMAN_STORAGE_SKU);
                        });
                    }

                    try {
                        $fullProduct = $this->productRepository->getById($product->getId());
                        $customizableOptions = $fullProduct->getOptions() ?? [];

                        foreach ($customizableOptions as $key => $customizableOption) {
                            if ($customizableOption->getTitle() == StorageData::STORAGE_ADDON_OPTIONS_TITLE) {
                                try {
                                    $this->optionRepository->delete($customizableOption);
                                } catch (\Exception $e) {
                                    $this->logger->error("Failed to delete option: " . $e->getMessage());
                                }
                            }
                        }

                        $newOptions = $this->optionFactory->create();
                        $newOptions
                            ->setTitle(StorageData::STORAGE_ADDON_OPTIONS_TITLE)
                            ->setType('drop_down')
                            ->setIsRequire(true)
                            ->setSortOrder(0)
                            ->setValues($addonOptions);

                        $fullProduct->addOption($newOptions);

                        // Direct product save is necessary to avoid issues with multiple customizable options being saved via repository, So don't replace it with repository save() method.
                        $fullProduct->save();

                        if ($isCommand) {
                            $output->writeln("<info>Storage Addon option added to product {$product->getSku()}</info>");
                        }

                    } catch (\Exception $e) {
                        if ($isCommand) {
                            $output->writeln("<error>Error while adding Storage Addon option to product {$product->getSku()}</error>");
                        }
                        $this->logger->error("Error while adding Storage Addon option to product {$product->getSku()}");
                        $this->logger->error($e->getMessage());
                    }
                }
            }
        }
    }

    /**
     * @param $sku
     * @param $sizeOptions
     * @param $storageOptions
     * @return string
     */
    private function extractOptionTitle($sku, $sizeOptions, $storageOptions): string
    {
        $storageCode = substr($sku, 0, 2);
        $sizeCode = substr($sku, 2, 2);

        $sizeValue = $sizeOptions[$sizeCode] ?? '';

        if (str_contains($sizeValue, 'Kingsize')) {
            $sizeValue = str_replace('Kingsize', 'King Size', $sizeValue);
            $sizeValue = trim($sizeValue);
        }

        if (str_contains($sizeValue, 'KIngsize')) {
            $sizeValue = str_replace('KIngsize', 'King Size', $sizeValue);
            $sizeValue = trim($sizeValue);
        }

        $storageValue = $storageOptions[$storageCode] ?? '';

        return $sizeValue ? $sizeValue . ' - ' . $storageValue : $storageValue;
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
            $childProducts = $this->configurable->getUsedProducts($addonsParentProduct);
        }

        return $childProducts;
    }

    /**
     * @return Collection|null
     */
    private function getConfigurableProductForStorageAddons(): Collection|null
    {
        $attributeSets = $this->storageDataHelper->getConfigValue(StorageData::STORAGE_ADDON_ALLOWED_ATTRIBUTE_SETS);
        $attributeSets = explode(",", $attributeSets);
        if (!empty($attributeSets)) {
            $productCollection = $this->collectionFactory->create();
            return $productCollection->addAttributeToSelect(['sku', 'is_storage_addon'])
                ->addFieldToFilter('attribute_set_id', ['in' => $attributeSets])
                ->addAttributeToFilter('type_id', ['eq' => 'configurable']);
        }

        return null;
    }
}
