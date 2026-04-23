<?php

declare(strict_types=1);

namespace Focus\CustomNewsLetter\Controller\Index;

use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Focus\CustomNewsLetter\Block\NewsletterPopup;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Newsletter\Model\SubscriberFactory;

/**
 * @Index
 */
class Index implements ActionInterface
{
    /**
     * @var JsonFactory
     */
    protected $jsonFactory;

    /**
     * @var NewsletterPopup
     */
    protected $newsletterPopup;

    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @var SubscriberFactory
     */
    private $subscriberFactory;

    /**
     * @param JsonFactory $jsonFactory
     * @param RequestInterface $request
     * @param NewsletterPopup $newsletterPopup
     * @param SubscriberFactory $subscriberFactory
     */
    public function __construct(
        JsonFactory       $jsonFactory,
        RequestInterface  $request,
        NewsletterPopup   $newsletterPopup,
        SubscriberFactory $subscriberFactory
    )
    {
        $this->jsonFactory = $jsonFactory;
        $this->request = $request;
        $this->newsletterPopup = $newsletterPopup;
        $this->subscriberFactory = $subscriberFactory;
    }

    /**
     * @return ResponseInterface|Json|ResultInterface
     */
    public function execute()
    {
        $resultJson = $this->jsonFactory->create();
        $email = $this->request->getParam('email');
        $subscriber = $this->subscriberFactory->create()->loadByEmail($email);

        if ($email) {
            if (!$subscriber->isSubscribed()) {
                $this->subscriberFactory->create()->subscribe($email);
                $response = ['success' => true, 'message' => __('Look out for an email in your inbox')];
                return $resultJson->setData($response);
            } else {
                return $resultJson->setData(['success' => false, 'message' => __('You are already subscribed for newsletters.')]);
            }
        }
        return $resultJson->setData(['invalid' => true, 'message' => __('Invalid email address')]);
    }
}
