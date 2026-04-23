<?php

declare(strict_types=1);

namespace Focus\PdpBestSellers\Model\Source\Config;

use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory as CategoryCollectionFactory;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

/**
 * @CategorySource
 */
class CategorySource extends AbstractSource
{
    /**
     * @var CategoryCollectionFactory
     */
    protected $categoryCollectionFactory;

    /**
     * Constructor
     *
     * @param CategoryCollectionFactory $categoryCollectionFactory
     */
    public function __construct(
        CategoryCollectionFactory $categoryCollectionFactory
    )
    {
        $this->categoryCollectionFactory = $categoryCollectionFactory;
    }

    /**
     * Get categories options
     *
     * @return array
     */
    public function getAllOptions()
    {
        if (!$this->_options) {
            $categories = $this->categoryCollectionFactory->create()
                ->addAttributeToSelect('name')
                ->addAttributeToSelect('is_active')
                ->addAttributeToFilter('is_active', 1)
                ->addOrderField('position');

            $options = [];
            foreach ($categories as $category) {
                $options[] = [
                    'value' => $category->getId(),
                    'label' => $category->getName(),
                ];
            }
            $this->_options = $options;
        }
        return $this->_options;
    }
}
