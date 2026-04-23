<?php

declare(strict_types=1);

namespace Focus\PdpMostPopularColorFabric\Model\Config;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Option\ArrayInterface;
use Magento\Eav\Model\Config as EavConfig;

/**
 * @AttributeSets
 */
class AttributeSets implements ArrayInterface
{
    /**
     * @var EavConfig
     */
    private $eavConfig;

    /**
     * @param EavConfig $eavConfig
     */
    public function __construct(EavConfig $eavConfig)
    {
        $this->eavConfig = $eavConfig;
    }

    /**
     * @return array
     * @throws LocalizedException
     */
    public function toOptionArray()
    {
        $attributeSets = $this->eavConfig->getEntityType('catalog_product')->getAttributeSetCollection();
        $options = [];

        foreach ($attributeSets as $set) {
            $options[] = [
                'value' => $set->getId(),
                'label' => $set->getAttributeSetName(),
            ];
        }

        return $options;
    }
}
