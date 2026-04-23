<?php

declare(strict_types=1);

namespace Focus\SalesOrderReportEmail\Logger;

use Magento\Framework\Logger\Handler\Base;
use Monolog\Logger;

/**
 * @Handler
 */
class Handler extends Base
{
    /**
     * Logging level
     * @var int
     */
    protected $loggerType = Logger::INFO;

    /**
     * File name
     * @var string
     */
    protected $fileName = '/var/log/daily_sales_order_report_email.log';
}
