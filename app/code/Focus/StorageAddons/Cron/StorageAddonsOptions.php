<?php

declare(strict_types=1);

namespace Focus\StorageAddons\Cron;

use Focus\StorageAddons\Helper\StorageData;
use Focus\StorageAddons\Model\AddonsCustomizableOption;

/**
 * Class StorageAddonsOptions
 *
 * @package Focus\StorageAddons\Cron
 */
class StorageAddonsOptions
{
    /**
     * @param StorageData $storageDataHelper
     * @param AddonsCustomizableOption $addonsCustomizableOption
     */
    public function __construct(
        private readonly StorageData              $storageDataHelper,
        private readonly AddonsCustomizableOption $addonsCustomizableOption,
    )
    {}

    /**
     * @return void
     */
    public function execute()
    {
        $cronEnabled = (bool)$this->storageDataHelper->getConfigValue(StorageData::STORAGE_ADDON_CRON_ENABLE);

        if ($cronEnabled) {
            $this->addonsCustomizableOption->addAddonsAsCustomisableOption();
        }
    }
}
