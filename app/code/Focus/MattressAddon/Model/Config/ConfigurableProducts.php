<?php

declare(strict_types=1);

namespace Focus\MattressAddon\Model\Config;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;

/**
 * @ConfigurableProducts
 */
class ConfigurableProducts implements OptionSourceInterface
{
    /**
     * @var ProductCollectionFactory
     */
    private ProductCollectionFactory $productCollectionFactory;

    /**
     * Constructor
     *
     * @param ProductCollectionFactory $productCollectionFactory
     */
    public function __construct(
        ProductCollectionFactory $productCollectionFactory,
    )
    {
        $this->productCollectionFactory = $productCollectionFactory;
    }

    /**
     * Return options array
     *
     * @return array
     */
    public function toOptionArray()
    {
        $options = [];

        $productCollection = $this->productCollectionFactory->create();
        $productCollection->addAttributeToSelect(['name', 'is_mattress_addon'])
            ->addAttributeToFilter('type_id', 'configurable')
            ->addAttributeToFilter('is_mattress_addon', 1);

        foreach ($productCollection as $product) {

            $options[] = [
                'value' => $product->getId(),
                'label' => $product->getName() . ' (' . $product->getSku() . ')',
            ];
        }

        return $options;
    }
}

