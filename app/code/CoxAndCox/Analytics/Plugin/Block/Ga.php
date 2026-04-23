<?php

declare(strict_types=1);

namespace CoxAndCox\Analytics\Plugin\Block;

use Magento\Sales\Model\Order;
use Magento\Sales\Model\Order\Item;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory;

class Ga
{
    /** @var CollectionFactory */
    private $_salesOrderCollection;

    public function __construct(CollectionFactory $salesOrderCollection)
    {
        $this->_salesOrderCollection = $salesOrderCollection;
    }

    public function aroundGetOrdersDataArray(\Magento\GoogleTagManager\Block\Ga $subject, callable $next)
    {
        $result = [];
        $orderIds = $subject->getOrderIds();
        if (empty($orderIds) || !is_array($orderIds)) {
            return $result;
        }
        $collection = $this->_salesOrderCollection->create();
        $collection->addFieldToFilter('entity_id', ['in' => $orderIds]);

        /** @var Order $order */
        foreach ($collection as $order) {
            $orderData = [
                'id' => $order->getIncrementId(),
                'revenue' => $order->getBaseGrandTotal(),
                'tax' => $order->getBaseTaxAmount(),
                'shipping' => $order->getBaseShippingInclTax(),
                'coupon' => (string)$order->getCouponCode(),
                'customer_email' => $order->getCustomerEmail(),
            ];

            $products = [];
            /** @var Item $item */
            foreach ($order->getAllVisibleItems() as $item) {
                $products[] = [
                    'id' => $item->getSku(),
                    'name' => $item->getName(),
                    'price' => $item->getBasePriceInclTax(),
                    'quantity' => $item->getQtyOrdered(),
                ];
            }

            $result[] = [
                'ecommerce' => [
                    'purchase' => [
                        'actionField' => $orderData,
                        'products' => $products
                    ],
                    'currencyCode' => $subject->getStoreCurrencyCode()
                ],
                'event' => 'purchase'
            ];
        }

        return $result;
    }
}
