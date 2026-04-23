<?php

declare(strict_types=1);

namespace Focus\SkuFormatUpdateProducts\Observer;

use Exception;
use Magento\Eav\Api\AttributeSetRepositoryInterface;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Catalog\Model\Product\Type;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Psr\Log\LoggerInterface;

/**
 * @UpdateSku
 */
class UpdateSku implements ObserverInterface
{
    /**
     * @var LoggerInterface
     */
    private $logger;

    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    private AttributeSetRepositoryInterface $attributeSetRepository;

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param LoggerInterface $logger
     * @param AttributeSetRepositoryInterface $attributeSet
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        LoggerInterface            $logger,
        AttributeSetRepositoryInterface $attributeSetRepository

    )
    {
        $this->productRepository = $productRepository;
        $this->logger = $logger;
        $this->attributeSetRepository = $attributeSetRepository;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $product = $observer->getProduct();
        $attributeSetName = null;

        if ($product->getData('sku_updated')) {
            return;
        }

        try {
            $attributeSetRepo = $this->attributeSetRepository->get($product->getAttributeSetId());
            $attributeSetName = $attributeSetRepo->getAttributeSetName();
        } catch (NoSuchEntityException $e) {
            $this->logger->error(sprintf(
                'Attribute set not found for product ID %d. Error: %s',
                $product->getId(),
                $e->getMessage()
            ));
            return;
        }

        if($attributeSetName && strtolower($attributeSetName) === 'garden moda')
        {
            return;
        }
        if ($product->getTypeId() == Type::TYPE_SIMPLE) {
            $sku = $product->getSku();
            $newSku = str_replace('-', '', $sku);
            $product->setSku($newSku);

            $product->setData('sku_updated', true);

            try {
                $this->productRepository->save($product);
            } catch (Exception $e) {
                $this->logger->critical('Unable to save product.' . $e->getMessage());
            }
        }
    }
}
