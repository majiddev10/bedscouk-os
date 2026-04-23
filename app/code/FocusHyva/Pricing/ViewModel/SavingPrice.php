<?php

declare(strict_types=1);

namespace FocusHyva\Pricing\ViewModel;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Pricing\Price\FinalPrice;
use Magento\Catalog\Pricing\Price\RegularPrice;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class SavingPrice implements ArgumentInterface
{
    /**
     * @param PriceCurrencyInterface $priceCurrency
     */
    public function __construct(
        private readonly PriceCurrencyInterface $priceCurrency
    ) {}

    /**
     * @param Product $product
     * @return float
     */
    public function getSavingAmount(Product $product): float
    {
        $regular = (float) $product->getPriceInfo()
            ->getPrice(RegularPrice::PRICE_CODE)->getAmount()->getValue();
        $final   = (float) $product->getPriceInfo()
            ->getPrice(FinalPrice::PRICE_CODE)->getAmount()->getValue();
        return max(0.0, $regular - $final);
    }

    /**
     * @param Product $product
     * @return bool
     */
    public function hasSaving(Product $product): bool
    {
        return $this->getSavingAmount($product) > 0;
    }

    /**
     * @param Product $product
     * @return string
     */
    public function getFormattedSaving(Product $product): string
    {
        return $this->priceCurrency->format($this->getSavingAmount($product), false);
    }
}
