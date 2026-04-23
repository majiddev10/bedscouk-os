<?php

declare(strict_types=1);

namespace Focus\SalesOrderReportEmail\Cron;

use Focus\SalesOrderReportEmail\Helper\Data as SalesOrderReportEmailHelper;
use Focus\SalesOrderReportEmail\Model\OrderReportData;
use Focus\SalesOrderReportEmail\Model\OrderReportEmailSender;
use Throwable;
use Focus\SalesOrderReportEmail\Logger\Logger as SalesOrderReportEmailLogger;

/**
 * @EmailSender
 */
class EmailSender
{
    /**
     * @var SalesOrderReportEmailHelper
     */
    private SalesOrderReportEmailHelper $salesOrderReportEmailHelper;

    /**
     * @var OrderReportEmailSender
     */
    private OrderReportEmailSender $salesOrderReportEmailSender;

    /**
     * @var OrderReportData
     */
    private OrderReportData $orderReportData;

    /**
     * @var SalesOrderReportEmailLogger
     */
    private SalesOrderReportEmailLogger $salesOrderReportEmailLogger;

    /**
     * @param SalesOrderReportEmailHelper $salesOrderReportEmailHelper
     * @param OrderReportEmailSender $salesOrderReportEmailSender
     * @param OrderReportData $orderReportData
     * @param SalesOrderReportEmailLogger $salesOrderReportEmailLogger
     */
    public function __construct(
        SalesOrderReportEmailHelper $salesOrderReportEmailHelper,
        OrderReportEmailSender      $salesOrderReportEmailSender,
        OrderReportData             $orderReportData,
        SalesOrderReportEmailLogger $salesOrderReportEmailLogger
    )
    {
        $this->salesOrderReportEmailHelper = $salesOrderReportEmailHelper;
        $this->salesOrderReportEmailSender = $salesOrderReportEmailSender;
        $this->orderReportData = $orderReportData;
        $this->salesOrderReportEmailLogger = $salesOrderReportEmailLogger;
    }

    /**
     * @return void
     */
    public function execute(): void
    {
        try {
            if (!$this->salesOrderReportEmailHelper->getGeneralConfig('enable')) {
                $this->salesOrderReportEmailLogger->info('Focus_SalesOrderReportEmail, Module is disabled.');

                return;
            }

            if (!$this->salesOrderReportEmailHelper->getGeneralConfig('email')) {
                $this->salesOrderReportEmailLogger->info('Focus_SalesOrderReportEmail, No emails configured.');

                return;
            }

            $date = date('Y-m-d', strtotime('-1 day'));
            $day = date('l', strtotime('-1 day'));
            $categoryTotals = $this->orderReportData->getOrderData($date);
            $this->salesOrderReportEmailSender->send($categoryTotals, $date, $day);

            $this->salesOrderReportEmailLogger->info('Focus_SalesOrderReportEmail: Email sent successfully, Category Totals: ' . json_encode($categoryTotals));
        } catch (Throwable $e) {
            $this->salesOrderReportEmailLogger->error('Focus_SalesOrderReportEmail, Cron execution failed: ' . $e->getMessage());
        }
    }
}
