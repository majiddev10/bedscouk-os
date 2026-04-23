<?php

declare(strict_types=1);

namespace Focus\PdpDeliveryMessage\Controller\Index;

use Exception;
use Magento\Framework\App\ActionInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\App\RequestInterface;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\Controller\ResultInterface;

/**
 * @DeliveryMessage
 */
class DeliveryMessage implements ActionInterface
{
    /**
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;

    /**
     * @var JsonFactory
     */
    private JsonFactory $resultJsonFactory;

    /**
     * @var RequestInterface
     */
    private RequestInterface $request;

    /**
     * @var Configurable
     */
    private Configurable $configurable;

    /**
     * @param ProductRepositoryInterface $productRepository
     * @param JsonFactory $resultJsonFactory
     * @param RequestInterface $request
     * @param Configurable $configurable
     */
    public function __construct(
        ProductRepositoryInterface $productRepository,
        JsonFactory                $resultJsonFactory,
        RequestInterface           $request,
        Configurable               $configurable
    )
    {
        $this->productRepository = $productRepository;
        $this->resultJsonFactory = $resultJsonFactory;
        $this->request = $request;
        $this->configurable = $configurable;
    }

    /**
     * @return ResponseInterface|Json|ResultInterface
     */
    public function execute(): Json|ResultInterface|ResponseInterface
    {
        $configData = json_decode($this->request->getParam('config_data'), true);
        $productId = $this->request->getParam('product_id');
        $result = $this->resultJsonFactory->create();

        try {
            $product = $this->productRepository->getById($productId);
            $configurableDeliveryMessage = $product->getData('delivery_message');

            $requiredAttributes = $this->configurable->getConfigurableAttributesAsArray($product);
            $requiredAttributeIds = array_column($requiredAttributes, 'attribute_id');

            $superAttribute = [];

            foreach ($configData as $attrCode => $attrData) {
                $superAttribute[(int)$attrData['attribute_id']] = (int)$attrData['id'];
            }

            foreach ($requiredAttributeIds as $attrId) {
                if (empty($superAttribute[$attrId])) {
                    return $result->setData(['success' => true, 'message' => (string)$configurableDeliveryMessage]);
                }
            }

            $childProduct = $this->configurable->getProductByAttributes($superAttribute, $product);
            $simpleDeliveryMessage = $childProduct->getData('delivery_message');

            if (empty($simpleDeliveryMessage) && !empty($configurableDeliveryMessage)) {
                $simpleDeliveryMessage = $configurableDeliveryMessage;
            }

            return $result->setData(['success' => true, 'message' => (string)$simpleDeliveryMessage]);
        } catch (Exception $e) {
            return $result->setData(['success' => false, 'message' => __('Error loading message')]);
        }
    }
}
