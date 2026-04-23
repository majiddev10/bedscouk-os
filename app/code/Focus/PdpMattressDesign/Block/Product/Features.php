<?php
declare(strict_types=1);

namespace Focus\PdpMattressDesign\Block\Product;

use Magento\Catalog\Model\Product;
use Magento\Cms\Model\Template\FilterProvider;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Framework\Registry;

/**
 * @Features
 */
class Features extends Template
{
    /**
     * @var Registry
     */
    protected Registry $registry;
    /**
     * @var FilterProvider
     */
    protected FilterProvider $filterProvider;

    /**
     * @param Context $context
     * @param Registry $registry
     * @param FilterProvider $filterProvider
     * @param array $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        FilterProvider $filterProvider,
        array $data = []
    ) {
        $this->registry = $registry;
        $this->filterProvider = $filterProvider;
        parent::__construct($context, $data);
    }

    /**
     * @return Product|null
     */
    public function getProduct(): ?Product
    {
        return $this->registry->registry('current_product');
    }

    /**
     * @return string
     * @throws \Exception
     */
    public function getFilteredFeaturesHtml(): string
    {
        $product = $this->getProduct();
        if (!$product) {
            return '';
        }

        $features = (string) $product->getData('mattress_product_feature');
        return $this->filterProvider->getPageFilter()->filter($features);
    }

    /**
     * @return bool
     * @throws \Exception
     */
    public function hasContent(): bool
    {
        return trim(strip_tags($this->getFilteredFeaturesHtml())) !== '';
    }
}
