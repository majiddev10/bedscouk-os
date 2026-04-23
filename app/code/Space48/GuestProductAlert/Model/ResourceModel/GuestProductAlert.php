<?php

namespace Space48\GuestProductAlert\Model\ResourceModel;

use Space48\GuestProductAlert\Setup\InstallSchema;

class GuestProductAlert extends \Magento\Framework\Model\ResourceModel\Db\AbstractDb
{

    public function _construct()
    {
        $this->_init(InstallSchema::DATABASE_TABLE_NAME_GUEST_PRODUCT_ALERT, 'alert_id');
    }
}
