<?php

declare(strict_types=1);

namespace Focus\ProductDescriptions\ViewModel;

use Magento\Framework\Registry;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;
use Magento\Catalog\Api\ProductRepositoryInterface;

/**
 * @GetProduct
 */
class GetProduct implements ArgumentInterface
{
    /**
     * @var Registry
     */
    private $registry;
    private $productRepository;

    private $categoryCollection;

    /**
     * @param Registry $registry
     */
    public function __construct(
        Registry $registry,
        CollectionFactory          $categoryCollection,
        ProductRepositoryInterface $productRepository

    )
    {
        $this->registry = $registry;
        $this->categoryCollection = $categoryCollection;
        $this->productRepository = $productRepository;


    }

    /**
     * @return mixed|null
     */
    public function getCurrentProduct()
    {
        return $this->registry->registry('current_product');
    }

    public function getCategoryName($productId)
    {
        $product = $this->productRepository->getById($productId);
        $categoryIds = $product->getCategoryIds();

        $selectedCategoryName = '';

        if (!empty($categoryIds) && is_array($categoryIds)) {
            $categories = $this->categoryCollection->create()
                ->addAttributeToSelect('*')
                ->addAttributeToFilter('entity_id', $categoryIds);

            $categoryNames = [];

            foreach ($categories as $category) {
                $categoryNames[] = $category->getName();
            }

            $categoryName = implode(' - ', $categoryNames);
        }
        
        foreach ($categoryNames as $categoryName){
            if ($categoryName == 'Bed Frames'){
                $selectedCategoryName = $categoryName;
                break;
            }
        }
        return $selectedCategoryName;
    }
}
