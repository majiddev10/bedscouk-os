<?php

declare(strict_types=1);

namespace Focus\PdpRelatedProducts\ViewModel;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Category\CollectionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * @GetCategories
 */
class GetCategories implements ArgumentInterface
{
    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var CollectionFactory
     */
    private $categoryCollection;

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param CollectionFactory $categoryCollection
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        CollectionFactory          $categoryCollection,
    )
    {
        $this->productRepository = $productRepository;
        $this->categoryCollection = $categoryCollection;
    }

    /**
     * @param $productId
     * @return string
     * @throws LocalizedException
     */
    public function getCategoriesName($productId)
    {
        $product = $this->productRepository->getById($productId);
        $categoryIds = $product->getCategoryIds();

        $categoryName = '';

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
        return $categoryName;
    }
}
