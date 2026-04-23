<?php

declare(strict_types=1);

namespace Focus\PdpMostPopularColorFabric\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

/**
 * @Data
 */
class Data extends AbstractHelper
{
    const XML_PATH_MOSTPOPULAR = 'mostpopularconfig/';

    /**
     * @param $code
     * @param $storeId
     * @return mixed
     */
    public function getGeneralConfig($code, $storeId = null)
    {
        return $this->getConfigValue(self::XML_PATH_MOSTPOPULAR . 'mostpopular/' . $code, $storeId);
    }

    /**
     * @param $field
     * @param $storeId
     * @return mixed
     */
    public function getConfigValue($field, $storeId = null)
    {
        return $this->scopeConfig->getValue(
            $field, ScopeInterface::SCOPE_STORE, $storeId
        );
    }

}
