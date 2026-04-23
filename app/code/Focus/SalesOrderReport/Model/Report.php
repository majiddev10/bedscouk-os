<?php
declare(strict_types=1);
namespace Focus\SalesOrderReport\Model;

use Magento\Framework\Model\AbstractModel;

class Report extends AbstractModel
{
    protected function _construct(): void
    {
        $this->_init(\Focus\SalesOrderReport\Model\ResourceModel\Report::class);
    }
}
