<?php

namespace Focus\SalesOrderReport\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Report extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('focus_sales_order_report_export_grid', 'entity_id');
    }
}
