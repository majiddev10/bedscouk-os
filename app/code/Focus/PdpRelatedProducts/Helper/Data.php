<?php

declare(strict_types=1);

namespace Focus\PdpRelatedProducts\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

/**
 * @Data
 */
class Data extends AbstractHelper
{
    const XML_PATH_MAX_RELATED_PRODUCTS = 'catalog/magento_targetrule/related_position_limit';

    /**
     * @return mixed
     */
    public function getMaxRelatedProducts()
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_MAX_RELATED_PRODUCTS,
            ScopeInterface::SCOPE_STORE
        );
    }
}
