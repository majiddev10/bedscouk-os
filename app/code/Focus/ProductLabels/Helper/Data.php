<?php

namespace Focus\ProductLabels\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Data extends AbstractHelper
{
    const XML_PATH_ENABLED       = 'productlabels/general/enabled';
    const XML_PATH_ATTRIBUTE_SET = 'productlabels/general/attribute_set_id';

    public function isEnabled($storeId = null)
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    public function getAttributeSetIds($storeId = null)
    {
        $value = $this->scopeConfig->getValue(
            self::XML_PATH_ATTRIBUTE_SET,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );

        if (empty($value)) {
            return [];
        }

        return array_filter(explode(',', $value));
    }
}