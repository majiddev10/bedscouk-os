<?php

declare(strict_types=1);

namespace Focus\MattressAddon\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

/**
 * @Data
 */
class Data extends AbstractHelper
{
    /**
     *
     */
    const XML_PATH_CRONMATTRESSADDON = 'mattressaddonconfig/cronScheduled/';

    /**
     *
     */
    const XML_PATH_DIVANS = 'mattressaddonconfig/divans/';

    /**
     *
     */
    const XML_PATH_FABRICBEDS = 'mattressaddonconfig/fabricbeds/';

    /**
     * @param $code
     * @param $storeId
     * @return mixed
     */
    public function getCronConfig($code, $storeId = null): mixed
    {
        return $this->getConfigValue(self::XML_PATH_CRONMATTRESSADDON . $code, $storeId);
    }

    /**
     * @param $field
     * @param $storeId
     * @return mixed
     */
    public function getConfigValue($field, $storeId = null): mixed
    {
        return $this->scopeConfig->getValue(
            $field, ScopeInterface::SCOPE_STORE, $storeId
        );
    }

    /**
     * @param $code
     * @param $storeId
     * @return mixed
     */
    public function getDivansConfig($code, $storeId = null): mixed
    {
        return $this->getConfigValue(self::XML_PATH_DIVANS . $code, $storeId);
    }

    /**
     * @param $code
     * @param $storeId
     * @return mixed
     */
    public function getFabricBedsConfig($code, $storeId = null): mixed
    {
        return $this->getConfigValue(self::XML_PATH_FABRICBEDS . $code, $storeId);
    }

}
