<?php

declare(strict_types=1);

namespace Focus\SalesOrderReportEmail\Model\Config;

use Exception;
use Magento\Cron\Model\Config\Source\Frequency;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Value;
use Magento\Framework\App\Config\ValueFactory;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Focus\SalesOrderReportEmail\Logger\Logger as SalesOrderReportEmailLogger;

/**
 * @CronConfig
 */
class CronConfig extends Value
{
    /**
     * Cron string path
     */
    const CRON_STRING_PATH = 'crontab/sales_email_sender_cron_group/jobs/focus_salesemailsender/schedule/cron_expr';

    /**
     * Cron model path
     */
    const CRON_MODEL_PATH = 'crontab/sales_email_sender_cron_group/jobs/focus_salesemailsender/run/model';

    /**
     * @var ValueFactory
     */
    private $_configValueFactory;

    /**
     * @var string
     */
    private $_runModelPath = '';

    /**
     * @param Context $context
     * @param Registry $registry
     * @param ScopeConfigInterface $config
     * @param TypeListInterface $cacheTypeList
     * @param ValueFactory $configValueFactory
     * @param SalesOrderReportEmailLogger $salesOrderReportEmailLogger
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param string $runModelPath
     * @param array $data
     */

    public function __construct(
        Context                     $context,
        Registry                    $registry,
        ScopeConfigInterface        $config,
        TypeListInterface           $cacheTypeList,
        ValueFactory                $configValueFactory,
        SalesOrderReportEmailLogger $salesOrderReportEmailLogger,
        AbstractResource            $resource = null,
        AbstractDb                  $resourceCollection = null,
                                    $runModelPath = '',
        array                       $data = []
    )
    {
        $this->_configValueFactory = $configValueFactory;
        $this->SalesOrderReportEmailLogger = $salesOrderReportEmailLogger;
        $this->_runModelPath = $runModelPath;
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }

    /**
     * {@inheritdoc}
     *
     * @return $this
     * @throws Exception
     */
    public function afterSave()
    {
        $time = $this->getData('groups/sales_email/fields/time/value');
        $frequency = $this->getData('groups/sales_email/fields/frequency/value');

        $cronExprArray = [
            intval($time[1]),
            intval($time[0]),
            $frequency == Frequency::CRON_MONTHLY ? '1' : '*',
            '*',
            $frequency == Frequency::CRON_WEEKLY ? '1' : '*',
        ];

        $cronExprString = join(' ', $cronExprArray);

        $this->SalesOrderReportEmailLogger->info('Generated Cron Expression: ' . $cronExprString);

        try {
            $this->_configValueFactory->create()->load(
                self::CRON_STRING_PATH,
                'path'
            )->setValue(
                $cronExprString
            )->setPath(
                self::CRON_STRING_PATH
            )->save();

            $this->_configValueFactory->create()->load(
                self::CRON_MODEL_PATH,
                'path'
            )->setValue(
                $this->_runModelPath
            )->setPath(
                self::CRON_MODEL_PATH
            )->save();

            $this->SalesOrderReportEmailLogger->info('Cron expression saved successfully.');

        } catch (Exception $e) {
            $this->SalesOrderReportEmailLogger->error('Error saving cron expression: ' . $e->getMessage());
            throw new Exception(('We can not save the cron expression.'));
        }

        return parent::afterSave();
    }
}
