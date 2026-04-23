<?php

declare(strict_types=1);

namespace FocusHyva\LayeredNavigation\ViewModel;

use Magento\Catalog\Model\Layer\CategoryFactory;
use Magento\Catalog\Model\Layer\Resolver;
use Magento\Catalog\Model\ResourceModel\Product\Collection as ProductCollection;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Store\Model\StoreManagerInterface;

class PriceFilter implements ArgumentInterface
{
    private ?float $minPrice = null;
    private ?float $maxPrice = null;

    public function __construct(
        private readonly Resolver $layerResolver,
        private readonly CategoryFactory $categoryLayerFactory,
        private readonly RequestInterface $request,
        private readonly StoreManagerInterface $storeManager
    ) {}

    /**
     * Full unfiltered category min price — uses a fresh layer so active filters don't affect the range.
     */
    public function getMinPrice(): float
    {
        if ($this->minPrice === null) {
            $this->minPrice = (float) floor(
                $this->getUnfilteredCollection()->getMinPrice()
            );
        }
        return $this->minPrice;
    }

    /**
     * Full unfiltered category max price — uses a fresh layer so active filters don't affect the range.
     */
    public function getMaxPrice(): float
    {
        if ($this->maxPrice === null) {
            $this->maxPrice = (float) ceil(
                $this->getUnfilteredCollection()->getMaxPrice()
            );
        }
        return $this->maxPrice;
    }

    public function getCurrentMinPrice(): float
    {
        $priceParam = $this->request->getParam('price');
        if ($priceParam && str_contains((string) $priceParam, '-')) {
            return (float) explode('-', (string) $priceParam)[0];
        }
        return $this->getMinPrice();
    }

    public function getCurrentMaxPrice(): float
    {
        $priceParam = $this->request->getParam('price');
        if ($priceParam && str_contains((string) $priceParam, '-')) {
            $parts = explode('-', (string) $priceParam);
            return isset($parts[1]) ? (float) $parts[1] : $this->getMaxPrice();
        }
        return $this->getMaxPrice();
    }

    public function getCurrencySymbol(): string
    {
        return (string) $this->storeManager->getStore()->getCurrentCurrency()->getCurrencySymbol();
    }

    public function hasPriceFilter(): bool
    {
        return (bool) $this->request->getParam('price');
    }

    /**
     * Fresh layer instance scoped to the current category, without any filters applied.
     * Mirrors Space48_PriceSlider's approach of using CategoryFactory::create().
     */
    private function getUnfilteredCollection(): ProductCollection
    {
        $layer = $this->categoryLayerFactory->create();
        $layer->setCurrentCategory(
            $this->layerResolver->get()->getCurrentCategory()
        );
        return $layer->getProductCollection();
    }
}
