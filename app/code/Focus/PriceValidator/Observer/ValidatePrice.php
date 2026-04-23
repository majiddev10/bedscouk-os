<?php

declare(strict_types=1);

namespace Focus\PriceValidator\Observer;

use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Exception\LocalizedException;

/**
 * @ValidatePrice
 */
class ValidatePrice implements ObserverInterface
{
    /**
     * @param Observer $observer
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer)
    {
        $product = $observer->getEvent()->getProduct();

        // Skip price check if product is configurable, or it belongs to storage addons
        if ($product->getTypeId() === Configurable::TYPE_CODE || preg_match('/^(S\d+A\d+|OSA\d+)$/', $product->getSku())) {
            return;
        }

        $price = (float)$product->getPrice();

        if ($price <= 0) {
            throw new LocalizedException(__('Product price must be greater than zero.'));
        }
    }
}
