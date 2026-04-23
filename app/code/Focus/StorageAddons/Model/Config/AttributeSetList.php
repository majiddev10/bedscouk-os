<?php

declare(strict_types=1);

namespace Focus\StorageAddons\Model\Config;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\Exception\LocalizedException;

/**
 * Class AttributeSetList
 *
 * @package Focus\StorageAddons\Model\Config
 */
class AttributeSetList implements OptionSourceInterface
{
    /**
     * @param EavConfig $eavConfig
     */
    public function __construct(
        private readonly EavConfig $eavConfig
    ){}

    /**
     * Getting Attributes Set List
     *
     * @return array
     * @throws LocalizedException
     */
    public function toOptionArray(): array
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
