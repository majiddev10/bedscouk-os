<?php

declare(strict_types=1);

namespace Focus\GardenModa\Block;

use Magento\Framework\View\Element\Template;
use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\Registry;
use Magento\Eav\Api\AttributeSetRepositoryInterface;

/**
 * @GetAttributeSet
 */
class GetAttributeSet extends Template
{
    /**
     * @var ProductFactory
     */
    private $productFactory;

    /**
     * @var Registry
     */
    private $registry;

    /**
     * @var AttributeSetRepositoryInterface
     */
    private $attributeSetRepository;

    /**
     * @param Template\Context $context
     * @param ProductFactory $productFactory
     * @param Registry $registry
     * @param AttributeSetRepositoryInterface $attributeSetRepository
     * @param array $data
     */
    public function __construct(
        Template\Context                $context,
        ProductFactory                  $productFactory,
        Registry                        $registry,
        AttributeSetRepositoryInterface $attributeSetRepository,
        array                           $data = []
    )
    {
        $this->productFactory = $productFactory;
        $this->registry = $registry;
        $this->attributeSetRepository = $attributeSetRepository;
        parent::__construct($context, $data);
    }

    /**
     * @return mixed|null
     */
    public function getProduct()
    {
        return $this->registry->registry('current_product');
    }

    /**
     * @return bool
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function isGardenModa()
    {
        $product = $this->getProduct();

        if ($product && $product->getId()) {
            $attributeSetId = $product->getAttributeSetId();
            $attributeSet = $this->attributeSetRepository->get($attributeSetId);

            return $attributeSet->getAttributeSetName() === "Garden Moda";
        }

        return false;
    }
}
