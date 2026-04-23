<?php

declare(strict_types=1);

namespace Focus\SalesOrderReport\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Api\Data\OrderItemExtensionFactory;
use Focus\SalesOrderReport\Model\Constants;

/**
 * @class SaveRrpInOrderItem
 */
class SaveRrpInOrderItem implements ObserverInterface
{
    /**
     * @var OrderItemExtensionFactory
     */
    private $orderItemExtensionFactory;

    /**
     * @param OrderItemExtensionFactory $orderItemExtensionFactory
     */
    public function __construct(
        OrderItemExtensionFactory $orderItemExtensionFactory
    )
    {
        $this->orderItemExtensionFactory = $orderItemExtensionFactory;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $order = $observer->getEvent()->getOrder();

        foreach ($order->getAllItems() as $orderItem) {
            $rrpIncVat = $orderItem->getProduct()->getPrice(); // Get the RRP from the product

            // Ensure the value is set as a float
            $rrpIncVat = (float)$rrpIncVat;

            // Use extension attributes to set the RRP Inc VAT
            $extensionAttributes = $orderItem->getExtensionAttributes();
            if ($extensionAttributes === null) {
                $extensionAttributes = $this->orderItemExtensionFactory->create();
            }
            $extensionAttributes->setRrpIncVat($rrpIncVat);
            $orderItem->setExtensionAttributes($extensionAttributes);

            // Save the value to the order item
            $orderItem->setData(Constants::RRP_INC_VAT, $rrpIncVat);
        }
    }
}
