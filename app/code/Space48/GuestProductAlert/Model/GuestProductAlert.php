<?php

namespace Space48\GuestProductAlert\Model;

class GuestProductAlert extends \Magento\Framework\Model\AbstractModel
{

    const ALERT_ID = 'alert_id';
    const ALERT_PRODUCT_ID = 'product_id';
    const ALERT_CUSTOMER_EMAIL = 'customer_email';
    const ALERT_WEBSITE_ID = 'website_id';

    public function _construct()
    {
        $this->_init(\Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert::class);
    }

    /**
     * @return int
     */
    public function getAlertId()
    {
        return $this->getData(self::ALERT_ID);
    }

    /**
     * @return int|null
     */
    public function getProductId()
    {
        return $this->getData(self::ALERT_PRODUCT_ID);
    }

    /**
     * @return int
     */
    public function getWebsiteId()
    {
        return $this->getData(self::ALERT_WEBSITE_ID);
    }

    /**
     * @return string|null
     */
    public function getCustomerEmail()
    {
        return $this->getData(self::ALERT_CUSTOMER_EMAIL);
    }

    /**
     * @param $productId
     */
    public function setProductId($productId)
    {
        $this->setData(self::ALERT_PRODUCT_ID, $productId);
    }

    /**
     * @param $customerEmail
     */
    public function setCustomerEmailProductId($customerEmail)
    {
        $this->setData(self::ALERT_CUSTOMER_EMAIL, $customerEmail);
    }

    /**
     * @param $websiteId
     */
    public function setWebsiteId($websiteId)
    {
        $this->setData(self::ALERT_WEBSITE_ID, $websiteId);
    }
}