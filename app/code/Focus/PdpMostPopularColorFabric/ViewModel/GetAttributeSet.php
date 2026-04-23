<?php

declare(strict_types=1);

namespace Focus\PdpMostPopularColorFabric\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Focus\PdpMostPopularColorFabric\Helper\Data;

/**
 * @GetAttributeSet
 */
class GetAttributeSet implements ArgumentInterface
{
    /**
     * @var Data
     */
    private Data $helper;

    /**
     * @param Data $helper
     */
    public function __construct(
        Data $helper
    )
    {
        $this->helper = $helper;
    }

    /**
     * @return mixed
     */
    public function getMostPopularModuleStatus(): mixed
    {
        return $this->helper->getGeneralConfig('enable');
    }

    /**
     * @return array|string[]
     */
    public function getSelectedAttributeSetIdsFromConfig(): array
    {
        $attributeSets = $this->helper->getGeneralConfig('attributeSets');

        if ($attributeSets) {
            $selectedAttributeSets = explode(",", $attributeSets);
        } else {
            $selectedAttributeSets = [];
        }

        return $selectedAttributeSets;
    }

    public function mostPopularColorFabricText()
    {
        return $this->helper->getGeneralConfig('popularText');
    }
}
