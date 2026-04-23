<?php
namespace Focus\PdpCheckAttributeSet\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\Registry;
use Magento\Eav\Api\AttributeSetRepositoryInterface;

class CustomCss extends Template
{
    protected $productFactory;
    protected $registry;
    protected $attributeSetRepository;

    public function __construct(
        Template\Context $context,
        ProductFactory $productFactory,
        Registry $registry,
        AttributeSetRepositoryInterface $attributeSetRepository,
        array $data = []
    ) {
        $this->productFactory = $productFactory;
        $this->registry = $registry;
        $this->attributeSetRepository = $attributeSetRepository;
        parent::__construct($context, $data);
    }

    public function getProduct()
    {
        return $this->registry->registry('current_product');
    }

    public function isGardanModa()
    {
        $product = $this->getProduct();
        if ($product && $product->getId()) {
            $attributeSetId = $product->getAttributeSetId(); // Get Attribute Set ID
            $attributeSet = $this->attributeSetRepository->get($attributeSetId);
            return $attributeSet->getAttributeSetName() === "Garden Moda";
        }
        return false;
    }
}
