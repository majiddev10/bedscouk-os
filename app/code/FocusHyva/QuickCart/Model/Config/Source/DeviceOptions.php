<?php

declare(strict_types=1);

namespace FocusHyva\QuickCart\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class DeviceOptions implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'all',     'label' => __('All Devices')],
            ['value' => 'desktop', 'label' => __('Desktop Only')],
            ['value' => 'mobile',  'label' => __('Mobile Only')],
        ];
    }
}
