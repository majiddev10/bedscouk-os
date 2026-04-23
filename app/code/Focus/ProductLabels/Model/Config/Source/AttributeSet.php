<?php

namespace Focus\ProductLabels\Model\Config\Source;

use Magento\Framework\Option\ArrayInterface;
use Magento\Eav\Model\ResourceModel\Entity\Attribute\Set\CollectionFactory;
use Magento\Eav\Model\Entity\Type;

class AttributeSet implements ArrayInterface
{
    protected $attributeSetCollectionFactory;
    protected $entityType;

    public function __construct(
        CollectionFactory $attributeSetCollectionFactory,
        Type $entityType
    ) {
        $this->attributeSetCollectionFactory = $attributeSetCollectionFactory;
        $this->entityType = $entityType;
    }

    public function toOptionArray()
    {
        $options = [['value' => '', 'label' => __('-- Please Select --')]];

        $entityTypeId = $this->entityType->loadByCode('catalog_product')->getId();

        $collection = $this->attributeSetCollectionFactory->create()
            ->addFieldToFilter('entity_type_id', $entityTypeId)
            ->setOrder('attribute_set_name', 'ASC');

        foreach ($collection as $attributeSet) {
            $options[] = [
                'value' => $attributeSet->getAttributeSetId(),
                'label' => $attributeSet->getAttributeSetName()
            ];
        }

        return $options;
    }
}