<?php
declare(strict_types=1);

namespace Focus\PdpMattressDesign\Block\Product;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Model\Product;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Framework\Registry;
use Magento\Store\Model\StoreManagerInterface;

class BestSellerList extends Template
{
    protected ProductRepositoryInterface $productRepository;
    protected CollectionFactory $collectionFactory;
    protected Registry $registry;
    protected StoreManagerInterface $storeManager;

    public function __construct(
        Context $context,
        ProductRepositoryInterface $productRepository,
        CollectionFactory $collectionFactory,
        Registry $registry,
        StoreManagerInterface $storeManager,
        array $data = []
    ) {
        $this->productRepository = $productRepository;
        $this->collectionFactory = $collectionFactory;
        $this->registry = $registry;
        $this->storeManager = $storeManager;
        parent::__construct($context, $data);
    }

    /**
     * @return \Magento\Catalog\Model\ResourceModel\Product\Collection
     */
    public function getBestSellerProducts()
    {
        $product = $this->getProduct();
        $skuList = $product ? $product->getData('mattress_product_best_seller') : null;

        if (!$skuList) {
            return [];
        }

        $skus = array_map('trim', explode(',', $skuList));

        $collection = $this->collectionFactory->create();
        $collection->addAttributeToSelect(['name', 'price', 'special_price', 'bestseller_image'])
            ->addFieldToFilter('sku', ['in' => $skus])
            ->addAttributeToFilter('status', 1)
            ->addAttributeToFilter('visibility', ['neq' => Visibility::VISIBILITY_NOT_VISIBLE]);

        return $collection;
    }

    /**
     * @return Product|null
     */
    public function getProduct(): ?Product
    {
        return $this->registry->registry('current_product');
    }

    /**
     * Get the full image URL from custom attribute 'bestseller_image'
     */
    public function getImageUrl(Product $product): string
    {
        $image = $product->getData('bestseller_image');
        if ($image) {
            $mediaUrl = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
            return $mediaUrl . 'catalog/product' . $image;
        }

        // Return placeholder
        return $this->getViewFileUrl('Magento_Catalog::images/product/placeholder/image.jpg');
    }
}
