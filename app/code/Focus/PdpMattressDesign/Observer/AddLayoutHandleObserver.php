<?php

declare(strict_types=1);

namespace Focus\PdpMattressDesign\Observer;

use Exception;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\App\RequestInterface;
use Magento\Catalog\Model\ProductRepository;
use Magento\Eav\Model\Entity\Attribute\SetFactory as AttributeSetFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * @AddLayoutHandleObserver
 */
class AddLayoutHandleObserver implements ObserverInterface
{
    /**
     * @var RequestInterface
     */
    protected $request;
    /**
     * @var ProductRepository
     */
    protected $productRepository;
    /**
     * @var AttributeSetFactory
     */
    protected $attributeSetFactory;
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;

    /**
     * @param RequestInterface $request
     * @param ProductRepository $productRepository
     * @param AttributeSetFactory $attributeSetFactory
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(
        RequestInterface     $request,
        ProductRepository    $productRepository,
        AttributeSetFactory  $attributeSetFactory,
        ScopeConfigInterface $scopeConfig
    )
    {
        $this->request = $request;
        $this->productRepository = $productRepository;
        $this->attributeSetFactory = $attributeSetFactory;
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        // Check if the module is enabled in admin config
        if (!$this->scopeConfig->isSetFlag(
            'customdesign/general/enable',
            ScopeInterface::SCOPE_STORE
        )) {
            return;
        }

        $skuList = $this->scopeConfig->getValue(
            'customdesign/general/mattress_skus',
            ScopeInterface::SCOPE_STORE
        );

        if (empty($skuList)) {
            return;
        }

        if ($this->request->getFullActionName() !== 'catalog_product_view') {
            return;
        }

        $productId = (int)$this->request->getParam('id');
        if (!$productId) {
            return;
        }

        try {
            $product = $this->productRepository->getById($productId);
            $attributeSet = $this->attributeSetFactory->create()->load($product->getAttributeSetId());
            $skuArray = array_map('trim', explode(',', $skuList));
            if ($attributeSet->getAttributeSetName() === 'Mattress') {
                if (in_array($product->getSku(), $skuArray)) {
                    $layout = $observer->getEvent()->getLayout();
                    $layout->getUpdate()->addHandle('catalog_product_view_mattress_layout');
                }
            }
        } catch (Exception $e) {
            // Optionally log the error
        }
    }
}
