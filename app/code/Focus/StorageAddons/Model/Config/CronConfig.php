<?php

declare(strict_types=1);

namespace Focus\StorageAddons\Model\Config;

use Exception;
use Magento\Cron\Model\Config\Source\Frequency;
use Magento\Framework\App\Cache\TypeListInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\Value;
use Magento\Framework\Data\Collection\AbstractDb;
use Magento\Framework\Model\Context;
use Magento\Framework\Model\ResourceModel\AbstractResource;
use Magento\Framework\Registry;
use Magento\Framework\App\Config\Storage\WriterInterface;

/**
 * Class CronConfig
 *
 * @package Focus\StorageAddons\Model\Config
 */
class CronConfig extends Value
{
    const CRON_STRING_PATH = 'storage_addons_job/schedule/cron_expr';

    /**
     * @param Context $context
     * @param Registry $registry
     * @param ScopeConfigInterface $config
     * @param TypeListInterface $cacheTypeList
     * @param WriterInterface $configWriter
     * @param AbstractResource|null $resource
     * @param AbstractDb|null $resourceCollection
     * @param array $data
     */
    public function __construct(
        Context                $context,
        Registry               $registry,
        ScopeConfigInterface   $config,
        TypeListInterface      $cacheTypeList,
        protected WriterInterface $configWriter,
        AbstractResource       $resource = null,
        AbstractDb             $resourceCollection = null,
        array                  $data = []
    )
    {
        parent::__construct($context, $registry, $config, $cacheTypeList, $resource, $resourceCollection, $data);
    }

    /**
     * @return CronConfig
     * @throws Exception
     */
    public function afterSave()
    {
        $time = $this->getData('groups/storage_addons_cron/fields/time/value');
        $frequency = $this->getData('groups/storage_addons_cron/fields/frequency/value');

        $cronExprArray = [(int)$time[1], (int)$time[0], $frequency == Frequency::CRON_MONTHLY ? '1' : '*', '*', $frequency == Frequency::CRON_WEEKLY ? '1' : '*'];
        $cronExprString = join(' ', $cronExprArray);

        try {
            $this->configWriter->save(self::CRON_STRING_PATH, $cronExprString);
        } catch (Exception $e) {
            throw new Exception("We can\'t save the cron expression.");
        }

        return parent::afterSave();
    }
}
