<?php

namespace Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert;

use Space48\GuestProductAlert\Model\GuestProductAlert;

class Collection extends \Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection
{

    public function _construct()
    {
        $this->_init(GuestProductAlert::class, \Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert::class);
    }

}