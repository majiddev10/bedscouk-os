<?php
declare(strict_types=1);

namespace Focus\OrderSubmitKSystem\Observer;

use Exception;
use Focus\OrderSubmitKSystem\Action\GetOrderExportItems;
use Focus\OrderSubmitKSystem\Logger\Logger;
use GuzzleHttp\Exception\GuzzleException;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Message\ManagerInterface;
use Magento\Sales\Model\Order;

class SubmitOrderObserver implements ObserverInterface
{
    /**
     * @var ManagerInterface
     */
    private ManagerInterface $manager;

    /**
     * @var Logger
     */
    private Logger $logger;

    /**
     * @var GetOrderExportItems
     */
    private GetOrderExportItems $getOrderExportItems;

    /**
     * @param ManagerInterface $manager
     * @param GetOrderExportItems $getOrderExportItems
     * @param Logger $logger
     */
    public function __construct(
        ManagerInterface $manager,
        GetOrderExportItems $getOrderExportItems,
        Logger $logger,
    ) {
        $this->manager = $manager;
        $this->logger = $logger;
        $this->getOrderExportItems = $getOrderExportItems;
    }

    /**
     * @param Observer $observer
     * @return void
     * @throws LocalizedException
     */
    final public function execute(Observer $observer): void
    {
        $order = $observer->getEvent()->getData('order');

        if (!$order) {
            throw new LocalizedException(__('Order object is missing in SubmitOrderObserver.'));
        }

        $orderId = (int)$order->getEntityId();

        if (!$orderId) {
            $this->manager->addErrorMessage(__('Order ID is missing.'));
            return;
        }

        try {
            /** Export the order to the K System */
            $results = $this->getOrderExportItems->execute($order);

            if (isset($results['consignment_data']['code'], $results['consignment_data']['url'])) {
                $kSystemCode = $results['consignment_data']['code'];
                $kSystemUrl = $results['consignment_data']['url'];

                /** Save the URL to the order */
                $order->setData('premier_deliveries_url_code', $kSystemUrl);
                $order->save();

                $this->logger->info("Order ID {$orderId}: Saved K-System Order Code {$kSystemCode} and URL {$kSystemUrl}");
            } else {
                $this->logger->warning("No code or URL returned for Order ID {$orderId}");
            }

        } catch (Exception | GuzzleException $e) {
            $errorMessage = $e->getMessage();
            $this->logger->error("Error exporting order for Order ID {$orderId}: {$errorMessage}");
            $this->manager->addErrorMessage(__('Error exporting order: %1', $errorMessage));
        }
    }
}
