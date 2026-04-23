<?php

declare(strict_types=1);

namespace Focus\StorageAddons\Helper;

use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\Source\Table;
use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Store\Api\StoreRepositoryInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * Class StorageData
 *
 * @package Focus\StorageAddons\Helper
 */
class StorageData extends AbstractHelper
{
    const STORAGE_ADDON_OPTIONS_TITLE = 'Storage Addon';
    const STORAGE_ADDON_ALLOWED_ATTRIBUTE_SETS = 'storage_addons/general/attribute_set_list';
    const STORAGE_ADDON_SPECIAL_CASE_SKUS = 'storage_addons/general/special_case_skus';
    const STORAGE_ADDON_OTTOMAN_STORAGE_ALLOWED_PRODUCT_SKUS = 'storage_addons/general/ottoman_storage_allowed_product_skus';
    const STORAGE_ADDON_CRON_ENABLE = 'storage_addons/storage_addons_cron/enable';
    const STORAGE_ADDON_POPULAR_TEXT = 'storage_addons/popular/popular_text';
    const STORAGE_ADDON_CONFIGURABLE_PRODUCT = 'storage_addons/popular/configurable_product';


    /**
     * @param Context $context
     * @param Config $eavConfig
     * @param StoreRepositoryInterface $storeRepository
     */
    public function __construct(
        Context                                   $context,
        private readonly Config                   $eavConfig,
        private readonly StoreRepositoryInterface $storeRepository
    )
    {
        parent::__construct($context);
    }

    /**
     * Retrieve config value by path and scope.
     *
     * @param string $path
     * @param string $scopeType
     * @param int|string|null $storeId
     * @return mixed
     */
    public function getConfigValue(string $path, string $scopeType = ScopeInterface::SCOPE_STORE, int|string|null $storeId = null): mixed
    {
        return $this->scopeConfig->getValue($path, $scopeType, $storeId);
    }

    /**
     * Retrieve popular addons product IDs as an array.
     */
    public function getPopularAddonProductIds(): array
    {
        $value = $this->getConfigValue(self::STORAGE_ADDON_CONFIGURABLE_PRODUCT);
        if (!$value) {
            return [];
        }

        if (!is_array($value)) {
            $value = explode(',', (string)$value);
            $value = array_map('intval', $value);
        }

        return $value;
    }

    /**
     * Retrieve popular addons text.
     */
    public function getPopularAddonText(): string
    {
        $value = $this->getConfigValue(self::STORAGE_ADDON_POPULAR_TEXT);
        return $value !== null ? (string)$value : '';
    }


    /**
     * @param $attributeCode
     * @param bool $includeStoreId
     * @return array
     * @throws LocalizedException
     */
    public function getAttributeOptions($attributeCode, bool $includeStoreId = false): array
    {
        $merged = [];

        $attribute = $this->eavConfig->getAttribute('catalog_product', $attributeCode);

        if ($includeStoreId) {
            $storeId = 1;
            try {
                $store = $this->storeRepository->get('default');
                $storeId = $store->getId();
                $this->_logger->error('Store ID: ' . $storeId);;
            } catch (\Exception $e) {
            }

            $attribute->setStoreId($storeId);
        }

        $source = $attribute->getSource();

        if ($source instanceof Table) {
            $options = $this->optionArrayToHashmap($source->getAllOptions(false, false));
            $adminOptions = $this->optionArrayToHashmap($source->getAllOptions(false, true));

            foreach ($adminOptions as $k => $v) {
                $merged[$v] = $options[$k] ?? $v;
            }
        }

        return $merged;
    }

    /**
     * @param $array
     * @return array
     */
    private function optionArrayToHashmap($array): array
    {
        $hashMap = [];

        foreach ($array as $option) {
            $hashMap[$option['value']] = (string)$option['label'];
        }

        return $hashMap;
    }

}
