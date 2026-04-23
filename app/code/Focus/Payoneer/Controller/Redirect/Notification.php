<?php

namespace Focus\Payoneer\Controller\Redirect;

use Exception;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\Request\Http;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Focus\Payoneer\Api\Data\NotificationInterfaceFactory;
use Focus\Payoneer\Api\PayoneerNotificationRepositoryInterface;
use Focus\Payoneer\Gateway\Config\Config;
use Focus\Payoneer\Model\PayoneerNotification;
use Focus\Payoneer\Model\PayoneerNotificationFactory;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Focus\Payoneer\Logger\NotificationLogger;
use Focus\Payoneer\Model\Adminhtml\Helper;
use Focus\Payoneer\Model\TransactionOrderUpdater;

/**
 * Class Notification
 *
 * Process Notification request
 */
class Notification implements CsrfAwareActionInterface
{
    /**
     * @var PayoneerNotificationFactory
     */
    protected $payoneerNotification;

    /**
     * @var Http
     */
    protected $request;

    /**
     * @var PayoneerNotificationRepositoryInterface
     */
    protected $notificationRepository;

    /**
     * @var NotificationInterfaceFactory
     */
    protected $notificationFactory;

    /**
     * @var OrderCollectionFactory
     */
    protected $orderCollectionFactory;

    /**
     * @var NotificationLogger
     */
    protected $notificationLogger;

    /**
     * @var TransactionOrderUpdater
     */
    protected $transactionOrderUpdater;

    /**
     * Notification constructor.
     *
     * @param PayoneerNotificationFactory $payoneerNotification
     * @param PayoneerNotificationRepositoryInterface $notificationRepository
     * @param NotificationInterfaceFactory $notificationFactory
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param NotificationLogger $notificationLogger
     * @param Http $request
     * @param TransactionOrderUpdater $transactionOrderUpdater
     */
    public function __construct(
        PayoneerNotificationFactory $payoneerNotification,
        PayoneerNotificationRepositoryInterface $notificationRepository,
        NotificationInterfaceFactory $notificationFactory,
        OrderCollectionFactory $orderCollectionFactory,
        NotificationLogger $notificationLogger,
        Http $request,
        TransactionOrderUpdater $transactionOrderUpdater
    ) {
        $this->payoneerNotification = $payoneerNotification;
        $this->notificationRepository = $notificationRepository;
        $this->notificationFactory = $notificationFactory;
        $this->request = $request;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->notificationLogger = $notificationLogger;
        $this->transactionOrderUpdater = $transactionOrderUpdater;
    }

    /**
     * Listen notification from payoneer side and save to db.
     *
     * @return ResponseInterface|ResultInterface|void|null
     * @throws Exception
     */
    public function execute()
    {
        try {
            $urlParams = $this->request->getParams();
            $post = $this->request->getContent();
            $postArray = json_decode($post, true);
            // Check for JSON decode errors
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->notificationLogger->addError(
                    __('Error decoding JSON: %1', json_last_error_msg())
                );
                return; // exit early after logging the error
            }
            
            if ($postArray['entity'] == Config::ENTITY_PAYMENT) {
                /** @var  PayoneerNotification $notification */
                $notification = $this->notificationFactory->create();
                $notification->addData([
                    'transactionId' => $postArray['transactionId'],
                    'longId' => $postArray['longId'],
                    'content' => $post,
                    'order_id' => $urlParams['order_id'],
                    'cron_status' => 0
                ]);
                $this->notificationRepository->save($notification);
                if (isset($postArray['statusCode']) &&
                    isset($postArray['interactionReason']) &&
                    $postArray['interactionReason'] != Helper::SYSTEM_FAILURE
                ) {
                    $this->transactionOrderUpdater->processNotificationResponse(
                        $notification->getOrderId(),
                        $postArray
                    );
                    $notification->setCronStatus(true);
                    $this->notificationRepository->save($notification);
                }
            }
        } catch (Exception $e) {
            $this->notificationLogger->addError(
                __(
                    'ErrorMessage = %1, OrderId = %2, NotificationResponse = %3.',
                    $e->getMessage(),
                    $urlParams['order_id'],
                    $post
                )
            );
        }
        exit; // @codingStandardsIgnoreLine
    }

    /**
     * Get the token from the order payment additional info.
     *
     * @param string $orderId
     * @return string|null
     */
    private function getTokenFromOrder($orderId)
    {
        $collection = $this->orderCollectionFactory->create();
        $collection->addFieldToFilter('increment_id', ['eq' => $orderId]);
        if ($collection->getSize()) {
            $order = $collection->getFirstItem();
            $payment = $order->getPayment();
            return $payment->getAdditionalInformation(Config::TOKEN_NOTIFICATION);
        }
        return null;
    }

    /**
     * @param RequestInterface $request
     * @return InvalidRequestException|null
     */
    public function createCsrfValidationException(RequestInterface $request): ?InvalidRequestException
    {
        return null;
    }

    /**
     * @param RequestInterface $request
     * @return bool|null
     */
    public function validateForCsrf(RequestInterface $request): ?bool
    {
        $orderId = $request->getParam('order_id');
        $notificationToken = $request->getParam('token');
        $orderToken = $this->getTokenFromOrder($orderId);
        if ($notificationToken == '' || $notificationToken == null || $notificationToken != $orderToken) {
            $this->notificationLogger->addError(
                __(
                    'Invalid token for order #%1, order token = %2, received token = %3',
                    $orderId,
                    $orderToken,
                    $notificationToken
                )
            );
            return false;
        }
        return true;
    }
}
