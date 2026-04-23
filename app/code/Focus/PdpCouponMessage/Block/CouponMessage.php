<?php

declare(strict_types=1);

namespace Focus\PdpCouponMessage\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Store\Model\StoreManagerInterface;
use Focus\PdpCouponMessage\Helper\Data;

/**
 * @CouponMessage
 */
class CouponMessage extends Template
{
    /**
     * @param Context $context
     * @param StoreManagerInterface $storeManager
     * @param Data $helperData
     */
    public function __construct(Context $context, StoreManagerInterface $storeManager, Data $helperData)
    {
        $this->_storeManager = $storeManager;
        $this->helperData = $helperData;
        parent::__construct($context);
    }

    /**
     * @return mixed
     */
    public function getModuleStatus()
    {
        return $this->helperData->getGeneralConfig('enable');
    }
}
