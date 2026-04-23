<?php

declare(strict_types=1);

namespace Focus\PdpMostPopularColorFabric\Model\Source\Config;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Eav\Model\Config;
use Magento\Framework\Exception\LocalizedException;

/**
 * @FabricColoursSource
 */
class FabricColoursSource extends AbstractSource
{
    /**
     * @var Config
     */
    private Config $eavConfig;

    /**
     * @param Config $eavConfig
     */
    public function __construct(
        Config $eavConfig
    )
    {
        $this->eavConfig = $eavConfig;
    }

    /**
     * @return array
     * @throws LocalizedException
     */
    public function getAllOptions(): array
    {
        if ($this->_options === null) {
            $attribute = $this->eavConfig->getAttribute('catalog_product', 'divan_colour');

            if ($attribute && $attribute->usesSource()) {
                $this->_options = $attribute->getSource()->getAllOptions();
            } else {
                $this->_options = [];
            }
        }

        return $this->_options;
    }
}
