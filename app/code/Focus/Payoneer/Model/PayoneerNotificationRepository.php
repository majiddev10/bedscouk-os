<?php

namespace Focus\Payoneer\Model;

use Exception;
use Magento\Framework\Exception\CouldNotSaveException;
use Focus\Payoneer\Api\Data\NotificationInterface;
use Focus\Payoneer\Api\PayoneerNotificationRepositoryInterface;
use Focus\Payoneer\Model\ResourceModel\PayoneerNotification;
use Focus\Payoneer\Model\PayoneerNotification as PayoneerNotificationModel;

class PayoneerNotificationRepository implements PayoneerNotificationRepositoryInterface
{
    /**
     * @var PayoneerNotification
     */
    private $notificationResource;

    /**
     * PayoneerNotificationRepository construct
     *
     * @param PayoneerNotification $notificationResource
     * @return void
     */
    public function __construct(
        PayoneerNotification $notificationResource
    ) {
        $this->notificationResource = $notificationResource;
    }

    /**
     * @inheriDoc
     */
    public function save(NotificationInterface $notification)
    {
        try {
            /** @var PayoneerNotificationModel $notification */
            $this->notificationResource->save($notification);
            return $notification;
        } catch (Exception $e) {
            throw new CouldNotSaveException(
                __('We couldn\'t save the notification. Try again later.')
            );
        }
    }
}
