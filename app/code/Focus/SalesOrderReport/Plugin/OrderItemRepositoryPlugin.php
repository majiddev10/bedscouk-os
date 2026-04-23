<?php

declare(strict_types=1);

namespace Focus\SalesOrderReport\Plugin;

use Magento\Sales\Api\Data\OrderItemExtensionFactory;
use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Sales\Api\OrderItemRepositoryInterface;
use Focus\SalesOrderReport\Model\Constants;

/**
 * @class OrderItemRepositoryPlugin
 */
class OrderItemRepositoryPlugin
{
    /**
     * @var OrderItemExtensionFactory
     */
    private $extensionFactory;

    /**
     * @param OrderItemExtensionFactory $extensionFactory
     */
    public function __construct(OrderItemExtensionFactory $extensionFactory)
    {
        $this->extensionFactory = $extensionFactory;
    }

    /**
     * @param OrderItemRepositoryInterface $subject
     * @param OrderItemInterface $orderItem
     * @return OrderItemInterface
     */
    public function afterGet(
        OrderItemRepositoryInterface $subject,
        OrderItemInterface           $orderItem
    ): OrderItemInterface
    {
        $this->loadExtensionAttributes($orderItem);
        return $orderItem;
    }

    /**
     * @param OrderItemRepositoryInterface $subject
     * @param $searchResult
     * @return mixed
     */
    public function afterGetList(
        OrderItemRepositoryInterface $subject,
                                     $searchResult
    ): mixed
    {
        foreach ($searchResult->getItems() as $orderItem) {
            $this->loadExtensionAttributes($orderItem);
        }
        return $searchResult;
    }

    /**
     * @param OrderItemInterface $orderItem
     * @return void
     */
    private function loadExtensionAttributes(OrderItemInterface $orderItem): void
    {
        $extensionAttributes = $orderItem->getExtensionAttributes();
        if ($extensionAttributes === null) {
            $extensionAttributes = $this->extensionFactory->create();
        }

        $rrpIncVat = $orderItem->getData(Constants::RRP_INC_VAT);
        $extensionAttributes->setRrpIncVat($rrpIncVat);
        $orderItem->setExtensionAttributes($extensionAttributes);
    }
}
