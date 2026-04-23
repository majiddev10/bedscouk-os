<?php

declare(strict_types=1);

namespace Focus\PdpMattressDesign\Plugin;

use Exception;
use Magento\Catalog\Model\ProductRepository;
use Magento\Catalog\Pricing\Render\FinalPriceBox;
use Magento\Eav\Model\Entity\Attribute\SetFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * @FinalPricePlugin
 */
class FinalPricePlugin
{
    /**
     * @var ProductRepository
     */
    protected $productRepository;

    /**
     * @var RequestInterface
     */
    protected $request;

    /**
     * @var SetFactory
     */
    protected $attributeSetFactory;

    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * Constructor
     *
     * @param ProductRepository $productRepository
     * @param RequestInterface $request
     * @param SetFactory $attributeSetFactory
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        ProductRepository      $productRepository,
        RequestInterface       $request,
        SetFactory             $attributeSetFactory,
        ScopeConfigInterface   $scopeConfig
    ) {
        $this->productRepository = $productRepository;
        $this->request = $request;
        $this->attributeSetFactory = $attributeSetFactory;
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * Modify the template before it is set in the FinalPriceBox, based on the attribute set name.
     *
     * @param FinalPriceBox $subject
     * @param string $template
     * @return string[]
     */
    public function beforeSetTemplate(FinalPriceBox $subject, $template)
    {
        // Check if module is enabled via system configuration
        if (!$this->scopeConfig->isSetFlag(
            'customdesign/general/enable',
            ScopeInterface::SCOPE_STORE
        )) {
            return [$template];
        }

        $skuList = $this->scopeConfig->getValue(
            'customdesign/general/mattress_skus',
            ScopeInterface::SCOPE_STORE
        );

        if (empty($skuList)) {
            return;
        }

        $productId = (int)$this->request->getParam('id');
        if (!$productId) {
            return [$template];
        }

        try {
            $product = $this->productRepository->getById($productId);
            $attributeSetId = $product->getAttributeSetId();

            $attributeSet = $this->attributeSetFactory->create()->load($attributeSetId);
            $attributeSetName = $attributeSet->getAttributeSetName();
            $skuArray = array_map('trim', explode(',', $skuList));

            if ($attributeSetName === 'Mattress') {
                     if (in_array($product->getSku(), $skuArray)) {
                        if ($template === 'Magento_ConfigurableProduct::product/price/final_price.phtml') {
                            return ['Focus_PdpMattressDesign::product/price/final_price.phtml'];
                        }
                     }
            }
        } catch (Exception $e) {
            // Log exception if needed
        }

        return [$template];
    }
}
