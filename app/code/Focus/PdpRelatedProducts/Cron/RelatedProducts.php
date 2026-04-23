<?php

declare(strict_types=1);

namespace Focus\PdpRelatedProducts\Cron;

use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Catalog\Api\Data\ProductLinkInterfaceFactory;
use Psr\Log\LoggerInterface;

/**
 * @RelatedProducts
 */
class RelatedProducts
{
    /**
     * @var CollectionFactory
     */
    private $collectionFactory;

    /**
     * @var ProductLinkInterfaceFactory
     */
    private $productLinkInterfaceFactory;

    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @param CollectionFactory $collectionFactory
     * @param ProductLinkInterfaceFactory $productLinkInterfaceFactory
     * @param LoggerInterface $logger
     */
    public function __construct(
        CollectionFactory           $collectionFactory,
        ProductLinkInterfaceFactory $productLinkInterfaceFactory,
        LoggerInterface             $logger
    ) {
        $this->collectionFactory = $collectionFactory;
        $this->productLinkInterfaceFactory = $productLinkInterfaceFactory;
        $this->logger = $logger;
    }

    /**
     * @return void
     */
    public function execute()
    {
//        $this->logger->info('Starting Related Products Cron Job.');
//
//        $productCollection = $this->collectionFactory->create();
//        $productCollection->addAttributeToSelect('*')
//            ->addAttributeToFilter('type_id', ['eq' => 'configurable']);
//
//        foreach ($productCollection as $product) {
//            if ($product->getTypeId() == 'configurable' && $product->getSku()) {
//                $mainProductSku = $product->getSku();
//                $productMainCategory = $product->getCategoryIds();
//                if ($productMainCategory) {
//                    $productCollectionByCategory = $this->collectionFactory->create();
//                    $productCollectionByCategory = $productCollectionByCategory->addAttributeToSelect('sku')
//                        ->addCategoriesFilter(['in' => $productMainCategory])
//                        ->addAttributeToFilter('type_id', ['eq' => 'configurable']);
//
//                    $linkData = [];
//                    $existingRelatedProducts = $product->getProductLinks();
//
//                    $existingRelatedProductsSku = [];
//                    foreach ($existingRelatedProducts as $existingRelatedProduct) {
//                        $existingRelatedProductsSku[] = $existingRelatedProduct->getData('linked_product_sku');
//                    }
//
//                    foreach ($productCollectionByCategory as $productByCategory) {
//                        if ($productByCategory->getTypeId() == 'configurable' && $productByCategory->getSku()) {
//                            $skuLink = $productByCategory->getSku();
//
//                            if ($skuLink == $mainProductSku) {
//                                continue;
//                            }
//
//                            if (!in_array($skuLink, $existingRelatedProductsSku)) {
//                                $linkedProduct = $product->loadByAttribute('sku', $skuLink);
//                                if ($linkedProduct) {
//                                    $productLinks = $this->productLinkInterfaceFactory->create();
//                                    $linkedProductData = $productLinks
//                                        ->setSku($product->getSku())
//                                        ->setLinkedProductSku($skuLink)
//                                        ->setLinkType('related');
//                                    $linkData[] = $linkedProductData;
//                                }
//                            }
//                        }
//                    }
//
//                    if (!empty($linkData)) {
//                        try {
//                            $mergedLinks = array_merge($existingRelatedProducts, $linkData);
//                            $product->setProductLinks($mergedLinks);
//                            $product->save();
//                            $this->logger->info('Saved related products for SKU: ' . $product->getSku());
//                        } catch (\Exception $e) {
//                            $this->logger->error('Failed to save related products for SKU: ' . $product->getSku() . ' - ' . $e->getMessage());
//                        }
//                    }
//                }
//            }
//        }
//
//        $this->logger->info('Completed Related Products Cron Job.');
    }
}
