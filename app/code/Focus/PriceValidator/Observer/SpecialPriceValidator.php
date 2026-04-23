<?php

declare(strict_types=1);

namespace Focus\PriceValidator\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Exception\LocalizedException;
use Magento\Catalog\Api\ProductRepositoryInterface;

/**
 * @SpecialPriceValidator
 */
class SpecialPriceValidator implements ObserverInterface
{
    /**
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;

    /**
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * @param Observer $observer
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer)
    {
        /** @var array $bunch */
        $bunch = $observer->getEvent()->getBunch();

        foreach ($bunch as $rowNum => $rowData) {
            $sku = $rowData['sku'];

            if (!isset($rowData['special_price']) || trim($rowData['special_price']) === '') {
                try {
                    $product = $this->productRepository->get($sku);
                    if ($product->getSpecialPrice() !== null) {
                        $product->setSpecialPrice(null);
                        $this->productRepository->save($product);
                    }
                } catch (\Magento\Framework\Exception\NoSuchEntityException $e) {
                    __($e->getMessage());
                }
            }
        }
    }
}
