<?php

declare(strict_types=1);

namespace Focus\BannersScheduling\Model\Config;

use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\ValueFactory;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Psr\Log\LoggerInterface;

/**
 * @CronConfig
 */
class CronConfig extends \Magento\Framework\App\Config\Value
{
    /**
     * Cron string path
     */
    const CRON_STRING_PATH = 'crontab/banners_scheduling_cron_group/jobs/focus_cronforbannersscheduling/schedule/cron_expr';

    /**
     * Cron model path
     */
    const CRON_MODEL_PATH = 'crontab/banners_scheduling_cron_group/jobs/focus_cronforbannersscheduling/run/model';

    /**
     * @var \Magento\Framework\App\Config\ValueFactory
     */
    private $_configValueFactory;

    /**
     * @var string
     */
    private $_runModelPath = '';

    /**
     * @var \Psr\Log\LoggerInterface
     */
    protected $_logger;

    /**
     * @param Context $context
     * @param Registry $registry
     * @param ScopeConfigInterface $config
     * @param TypeListInterface $cacheTypeList
     * @param ValueFactory $configValueFactory
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param LoggerInterface $logger
     * @param array $data
     */

    public function __construct(
        \Magento\Framework\Model\Context                        $context,
        \Magento\Framework\Registry                             $registry,
        \Magento\Framework\App\Config\ScopeConfigInterface      $config,
        \Magento\Framework\App\Cache\TypeListInterface          $cacheTypeList,
        \Magento\Framework\App\Config\ValueFactory              $configValueFactory,
        \Magento\Framework\Model\ResourceModel\AbstractResource $resource = null,
        \Magento\Framework\Data\Collection\AbstractDb           $resourceCollection = null,
        \Psr\Log\LoggerInterface                                $logger,
                                                                $runModelPath = '',
        array                                                   $data = []
    )
    {
        $this->_configValueFactory = $configValueFactory;
        $this->_runModelPath = $runModelPath;
        $this->_logger = $logger;
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }

    /**
     * {@inheritdoc}
     *
     * @return $this
     * @throws \Exception
     */
    public function afterSave()
    {
        $time = $this->getData('groups/banners_scheduler_config/fields/time/value');
        $frequency = $this->getData('groups/banners_scheduler_config/fields/frequency/value');

        $cronExprArray = [
            intval($time[1]), // Minute
            intval($time[0]), // Hour
            $frequency == \Magento\Cron\Model\Config\Source\Frequency::CRON_MONTHLY ? '1' : '*', // Day of Month
            '*', // Month
            $frequency == \Magento\Cron\Model\Config\Source\Frequency::CRON_WEEKLY ? '1' : '*', // Day of Week
        ];

        $cronExprString = join(' ', $cronExprArray);

        // Log the generated cron expression
        $this->_logger->info('Generated Cron Expression: ' . $cronExprString);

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

            // Log success
            $this->_logger->info('Cron expression saved successfully.');

        } catch (\Exception $e) {
            // Log error
            $this->_logger->error('Error saving cron expression: ' . $e->getMessage());
            throw new \Exception(('We can not save the cron expression.'));
        }

        return parent::afterSave();
    }
}
