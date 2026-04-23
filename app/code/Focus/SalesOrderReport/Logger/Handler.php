<?php

namespace Focus\SalesOrderReport\Logger;

use Monolog\Logger;

use Magento\Framework\Logger\Handler\Base;

/**
 * @class Handler
 */
class Handler extends Base
{
    /**
     * @var string
     */
    protected $fileName = '/var/log/Report/SalesReport.log';
    /**
     * @var int
     */
    protected $loggerType = Logger::DEBUG;
}
