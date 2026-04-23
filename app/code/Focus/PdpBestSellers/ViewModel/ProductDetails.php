<?php

declare(strict_types=1);

namespace Focus\PdpBestSellers\ViewModel;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Block\ArgumentInterface;

/**
 * @ProductDetails
 */
class ProductDetails implements ArgumentInterface
{

    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var Registry
     */
    private $registry;

    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @param CollectionFactory $collectionFactory
     * @param Registry $registry
     */
    public function __construct(
        CollectionFactory          $collectionFactory,
        Registry                   $registry,
        ProductRepositoryInterface $productRepository
    )
    {
        $this->collectionFactory = $collectionFactory;
        $this->registry = $registry;
        $this->productRepository = $productRepository;
    }

    /**
     * @return Collection
     */
    public function getBestSellerProduct()
    {
        $productCollectionByCategory = '';
        $product = $this->getCurrentProduct();
        $currentProductName = $product->getName();
        $bestSellerCategoryIds = $product->getData('best_seller_products');
        if ($bestSellerCategoryIds) {
            $productCollectionByCategory = $this->collectionFactory->create();
            $productCollectionByCategory = $productCollectionByCategory->addAttributeToSelect('*')
                ->addAttributeToFilter('type_id', array('eq' => 'configurable'))
                ->addAttributeToFilter('status', array('eq' => 1))
                ->addAttributeToFilter('name', array('neq' => $currentProductName))
                ->addCategoriesFilter(['in' => $bestSellerCategoryIds])
                ->setPageSize(12);
        }

        return $productCollectionByCategory;
    }

    /**
     * @return mixed|null
     */
    public function getCurrentProduct()
    {
        return $this->registry->registry('current_product');
    }
}
