<?php
/**
 * ZigZag Order Status Update Event Observer
 *
 * @category    ZigzagGlobal
 * @package     ZigzagGlobal_Zigzag
 * @author      ZigzagGlobal Magento Team
 */
namespace ZigzagGlobal\Zigzag\Observer;

use Magento\Framework\App\Action\Context;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Sales\Model\Order;
use ZigzagGlobal\Zigzag\Helper\Data;
use ZigzagGlobal\Zigzag\Logger\Logger;

class StatusUpdate implements \Magento\Framework\Event\ObserverInterface
{

    protected $_order;
    protected $_helper;
    protected $_logger;

    public function __construct(
        Context $context,
        Data $helper,
        Order $order,
        Logger $logger) {
        $this->_logger = $logger;
        $this->_helper = $helper;
        $this->_order = $order;
    }

    public function execute(EventObserver $observer)
    {
        /** @var \Magento\Sales\Model\Order\Item $item */

        return $this->statusUpdate($observer);
    }
    /**
     * This function will be triggered
     * on sales_order_shipment_save_commit_after event
     * and sales_order_invoice_save_commit_after.
     * Then if order state is complete 
     * it will call helper function to put order data to zigzag.
     * If order posted to ZigZag successfully then it will
     * set ZigzagReturnKey in order.
     * Else 'N/A' will be set to ZigzagReturnKey in order
     * @param $observer
     */
    public function statusUpdate($observer)
    {
        try {
            $this->_helper->createLogs("1. Observer Called ");
            $event          = $observer->getEvent();
            $event_name     = $event->getName();
            $this->_helper->createLogs("2. Observer: " . $event_name . " Event fired");
            
            if ($event_name == 'sales_order_shipment_save_commit_after') {
                $shipment   = $observer->getEvent()->getShipment();
                $orderData  = $shipment->getOrder();
            } elseif ($event_name == 'sales_order_invoice_save_commit_after') {
                $invoice    = $observer->getEvent()->getInvoice();
                $orderData  = $invoice->getOrder();
            }
        /** @var \Magento\Sales\Model\Order $order */
            $orderID    = $orderData->getData('increment_id');
            $state      = $orderData->getState();

            $this->_helper->createLogs("3. " . $event_name . " Observer: for order id " . $orderID . " Event fired");
            $this->_helper->createLogs("4. " . $event_name . " Observer: for order id " . $orderID . " ,order state is " . $state);
            if ($state == "complete") {
                $this->_helper->createLogs("5. " . $event_name . " Observer: for order id " . $orderID . " ,order state is complete");
                $order = $this->_order->loadByAttribute('increment_id', $orderID);

                if ($order->getZigzagReturnKey() == null || $order->getZigzagReturnKey() == 'N/A') {
                    $zigzagId = $this->_helper->getOrderJson($order);
                    $this->_helper->createLogs("6. " . $event_name . " Observer: for order id " . $orderID . " , ZigZag ID is: " . $zigzagId);
                    $order->setZigzagReturnKey($zigzagId);
                    $order->save();
                } else {
                    $this->_helper->createLogs("6. " . $event_name . " Observer: for order id " . $orderID . " , ZigZag ID already exists");
                }
            }
        } catch (\Exception $e) {
            $this->_helper->createLogs("Exception in statusUpdate Observer: " . $e->getMessage());
        }

    }
}
