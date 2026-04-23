<?php

declare(strict_types=1);

namespace Focus\PdpMattressDesign\Block\Product;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Helper\Image as ImageHelper;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\View\Element\Template;
use Magento\Store\Model\ScopeInterface;
use Magento\Framework\Registry;

/**
 * @MattressCustomLabels
 */
class MattressCustomLabels extends Template
{
    protected ScopeConfigInterface $scopeConfig;
    protected Registry $registry;
    protected ImageHelper $imageHelper;

    public function __construct(
        Template\Context $context,
        Registry $registry,
        ImageHelper $imageHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->scopeConfig = $context->getScopeConfig();
        $this->registry = $registry;
        $this->imageHelper = $imageHelper;
    }

    /**
     * Get system config value for express delivery label
     */
    public function getExpressDeliveryLabel(): ?string
    {
        return $this->scopeConfig->getValue(
            'customdesign/general/express_delivery_label',
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * Get current product from registry
     */
    public function getProduct(): ?Product
    {
        return $this->registry->registry('current_product');
    }

    /**
     * Get product label image URL from custom product attribute
     */
    public function getProductLabelImageUrl(): ?string
    {
        $product = $this->getProduct();

        if (!$product || !$product->getData('product_lable') || $product->getData('product_lable') =='no_selection') {
            return null;
        }

        return $this->imageHelper
            ->init($product, 'product_base_image') // or use 'product_page_image_small' if needed
            ->setImageFile($product->getData('product_lable'))
            ->getUrl();
    }
}
