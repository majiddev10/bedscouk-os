<?php

namespace Focus\SalesOrderReport\Model\ResourceModel\Report;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Focus\SalesOrderReport\Model\Report as ReportModel;
use Focus\SalesOrderReport\Model\ResourceModel\Report as ReportResourceModel;

/**
 * @class Collection
 */
class Collection extends AbstractCollection
{
    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(
            ReportModel::class,
            ReportResourceModel::class
        );
    }
}
