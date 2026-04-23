<?php

namespace CoxAndCox\Klarna\Observer;

use Magento\Framework\DB\TransactionFactory;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\Order\Invoice;
use Psr\Log\LoggerInterface;

class CaptureKlarnaOrder implements ObserverInterface
{
    const LOG_MESSAGE = 'CoxAndCox_Klarna: ';
    const KP_METHOD_CODE = 'klarna_kp';
    protected TransactionFactory $transactionFactory;
    protected LoggerInterface $logger;

    /**
     * @param TransactionFactory $transactionFactory
     * @param LoggerInterface $logger
     */
    public function __construct(
        TransactionFactory $transactionFactory,
        LoggerInterface $logger
    ) {
        $this->transactionFactory = $transactionFactory;
        $this->logger = $logger;
    }

    /**
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer)
    {
        try {
            $order = $observer->getData('order');
            if ($order && $order->canInvoice() && ($payment = $order->getPayment())
                && ($payment->getData('method') ==  self::KP_METHOD_CODE)) {
                    $invoice = $order->prepareInvoice();
                    $invoice->setRequestedCaptureCase(Invoice::CAPTURE_ONLINE);
                    $invoice->getOrder()->setIsInProcess(true);
                    $invoice->register();

                    $transaction = $this->transactionFactory->create();
                    $transaction->addObject($order)
                        ->addObject($invoice)
                        ->addObject($invoice->getOrder())->save();
            }
        } catch (\Exception $e) {
            $this->logger->error(self::LOG_MESSAGE . $e->getMessage());
        }
    }
}
