<?php
declare(strict_types=1);

namespace Focus\OrderSubmitKSystem\Action;

use Exception;
use GuzzleHttp\Exception\GuzzleException;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Api\Data\OrderInterface;
use Focus\OrderSubmitKSystem\Logger\Logger;
use Focus\OrderSubmitKSystem\Model\Config;
use Focus\OrderSubmitKSystem\Helper\TransactionInfo;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Eav\Api\AttributeSetRepositoryInterface;
use Magento\ConfigurableProduct\Model\ResourceModel\Product\Type\Configurable;

/**
 * @class GetOrderExportItems
 */
class GetOrderExportItems
{
    private KSystemPushDetailsToWebservice $kSystemPushService;
    private Logger $logger;
    private Config $config;
    private TransactionInfo $transactionInfo;

    private $categoryFactory;
    private ProductRepositoryInterface $productRepository;
    private AttributeSetRepositoryInterface $attributeSetRepository;
    private Configurable $configurableProduct;

    /**
     * @param KSystemPushDetailsToWebservice $kSystemPushService
     * @param Logger $logger
     * @param Config $config
     * @param TransactionInfo $transactionInfo
     * @param CategoryFactory $categoryFactory
     * @param ProductRepositoryInterface $productRepository
     * @param AttributeSetRepositoryInterface $attributeSetRepository
     * @param Configurable $configurableProduct
     * @param array $allowedTypes
     */
    public function __construct(
        KSystemPushDetailsToWebservice $kSystemPushService,
        Logger                         $logger,
        Config                         $config,
        TransactionInfo                $transactionInfo,
        \Magento\Catalog\Model\CategoryFactory $categoryFactory,
        ProductRepositoryInterface     $productRepository,
        AttributeSetRepositoryInterface $attributeSetRepository,
        Configurable $configurableProduct,
        array                          $allowedTypes = []
    )
    {
        $this->kSystemPushService = $kSystemPushService;
        $this->logger = $logger;
        $this->config = $config;
        $this->transactionInfo = $transactionInfo;
        $this->categoryFactory = $categoryFactory;
        $this->productRepository = $productRepository;
        $this->attributeSetRepository = $attributeSetRepository;
        $this->configurableProduct = $configurableProduct;
    }

    /**
     * Executes the export of order data.
     *
     * @param OrderInterface $order
     * @return array
     * @throws Exception
     * @throws GuzzleException
     */
    final public function execute(OrderInterface $order): array
    {
        $results = [];

        /** Check if the module is enabled */
        if ($this->config->isModuleEnabled()) {

            $billingAddress = $order->getBillingAddress();
            $shippingAddress = $order->getShippingAddress();

            $lineItems = [];
            foreach ($order->getAllVisibleItems() as $item) {

                //retrieving parent Attribute Set Name
                $finalAttributeSet = 'N/A';
                try {
                    $productId = (int)$item->getProductId();
                    $parentProduct = $this->productRepository->getById($productId);
                    $attributeSetId = $parentProduct->getAttributeSetId();
                    $attributeSet = $this->attributeSetRepository->get($attributeSetId);
                    $parentAttributeSet = $attributeSet->getAttributeSetName();
                    $finalAttributeSet = $this->getFinalAttributeName($parentAttributeSet);
                } catch (Exception $e) {
                    $this->logger->error('Error fetching parent product attribute set: ' . $e->getMessage());
                }

                $sku = $item->getSku();
                $sku = preg_replace('/-D/', '-', $sku);
                $sku = preg_replace('/-(OS|S)/', '$1', $sku);

                $quantity = (int)$item->getQtyOrdered();
                $price = (float)$item->getPrice();


                if (isset($lineItems[$sku])) {
                    $lineItems[$sku]['quantity'] += $quantity;
                } else {

                    $lineItems[$sku] = [
                        'sku' => $sku,
                        'price' => $price,
                        'quantity' => $quantity,
                        'parent_cat' => $finalAttributeSet,
                    ];
                }
            }

            $lineItems = array_values($lineItems);

            $payment = $order->getPayment();
            $paymentMethod = $payment->getMethod();
            $telephone = $shippingAddress->getTelephone();

            $orderPayload = [
                'date_created' => $order->getCreatedAt(),
                'date_paid' => $order->getUpdatedAt(),
                'total' => (float)$order->getGrandTotal(),
                'company' => $this->config->kSystemGetCompany(),
                'payment_method' => $paymentMethod,
                'discount_total' => (float)$order->getDiscountAmount(),
                'number' => $order->getIncrementId(),
                'dispatchType' => $order->getShippingMethod(),
//                $orderId = (int)$order->getId(),
//                'transaction_id' => $this->transactionInfo->getTransactionIdByOrderId($orderId),
                'transaction_id' => null,

                'meta_data' => [
                    'date' => null,
                    'mobile' => null
                ],
                'shipping' => [
                    'first_name' => $shippingAddress->getFirstname(),
                    'last_name' => $shippingAddress->getLastname(),
                    'address_1' => $shippingAddress->getStreetLine(1),
                    'address_2' => $shippingAddress->getStreetLine(2) ?? '',
                    'city' => $shippingAddress->getCity(),
                    'postcode' => $shippingAddress->getPostcode()
                ],
                'billing' => [
                    'first_name' => $billingAddress->getFirstname(),
                    'last_name' => $billingAddress->getLastname(),
                    'address_1' => $billingAddress->getStreetLine(1),
                    'address_2' => $billingAddress->getStreetLine(2) ?? '',
                    'city' => $billingAddress->getCity(),
                    'postcode' => $billingAddress->getPostcode(),
                    'email' => $billingAddress->getEmail(),
                    'phone' => $telephone
                ],
                'line_items' => $lineItems
            ];

            try {
                /** Log payload before sending as NOTICE */
                $this->logger->notice('Sending payload to K-System:', [
                    'order_id' => $order->getEntityId(),
                    'payload' => $orderPayload
                ]);

                /** Execute API call */
                $results['consignment_data'] = $this->kSystemPushService->execute($orderPayload);

                $this->logger->notice('Received response from K-System:', [
                    'order_id' => $order->getEntityId(),
                    'response' => $results['consignment_data'] ?? []
                ]);

            } catch (GuzzleException|LocalizedException $e) {
                $this->logger->error('Error during order export: ' . $e->getMessage(), [
                    'order_id' => $order->getEntityId(),
                    'payload' => $orderPayload
                ]);
                throw $e;
            }

            /** Save the code and URL to the Magento order */
            if (isset($results['consignment_data']['code'], $results['consignment_data']['url'])) {
                $kSystemCode = $results['consignment_data']['code'];
                $kSystemUrl = $results['consignment_data']['url'];

                $order->setData('premier_deliveries_url_code', $kSystemUrl);
                $order->save();

                $this->logger->notice(__('Successfully exported order with code: ') . $kSystemCode);
                $this->logger->notice(__('Order tracking URL: ') . $kSystemUrl);
                $this->logger->info('Saved K-System Order Code and URL: ' . $kSystemCode . ' | ' . $kSystemUrl);
            } else {
                $this->logger->warning(__('Code or URL not returned from the K-System service.'));
            }

            return $results;
        }

        return [];
    }

    private function getFinalAttributeName($parentAttributeSet)
    {
        $lowerCaseAttributeSet = strtolower($parentAttributeSet);
        $attributes = ["divan beds", "divan set 1", "divan set 2", "divan set 3", "divan set 4", "divan set 5"];
        if($lowerCaseAttributeSet == "fabric beds"){
            return "Bed Frames";
        } else if(in_array($lowerCaseAttributeSet, $attributes)){
            return "Divan Beds";
        } else if($lowerCaseAttributeSet == "headboards"){
            return "Headboards";
        } else if($lowerCaseAttributeSet == "mattress"){
            return "Mattresses";
        } else {
            return $parentAttributeSet;
        }
    }
}

