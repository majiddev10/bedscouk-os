<?php declare(strict_types=1);

namespace Space48\GuestProductAlert\Controller\Alert;

use Magento\Framework\App\Action\Context;
use Magento\Customer\Model\Session as CustomerSession;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\ProductAlert\Model\StockFactory as ProductAlertStockFactory;
use Magento\ProductAlert\Model\ResourceModel\Stock as ProductAlertStockResourceModel;
use Space48\GuestProductAlert\Model\GuestProductAlertFactory;
use Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert as GuestProductAlertResourceModel;

class Index extends \Magento\Framework\App\Action\Action
{

    const POST_EMAIL = 'email';
    const POST_PRODUCT_ID = 'product_id';
    const POST_CUSTOMER_ID = 'customer_id';
    const POST_IS_LOGGED_IN = 'is_logged_in';
    const POST_WEBSITE_ID = 'website_id';

    const PRODUCT_ALERT_PRODUCT_ID = 'product_id';
    const PRODUCT_ALERT_WEBSITE_ID = 'website_id';
    const PRODUCT_ALERT_CUSTOMER_ID = 'customer_id';

    /** @var \Magento\Store\Model\StoreManagerInterface */
    protected $storeManager;

    /** @var \Magento\Framework\Controller\ResultFactory */
    protected $resultFactory;

    /** @var \Magento\Customer\Model\Session */
    private $customerSession;

    /** @var \Magento\Framework\Data\Form\FormKey\Validator */
    private $formKeyValidator;

    /** @var \Magento\ProductAlert\Model\Stock */
    private $productAlertStockFactory;

    /** @var \Magento\ProductAlert\Model\ResourceModel\Stock */
    private $productAlertStockResourceModel;

    /** @var \Space48\GuestProductAlert\Model\GuestProductAlert */
    private $guestProductAlertFactory;

    /** @var \Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert */
    private $guestProductAlertResourceModel;

    private $defaultSuccessResponse = [
        'success' => true,
        'response' => 'Successfully added the alert.'
    ];

    public function __construct(
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        ProductAlertStockFactory $productAlertStockFactory,
        ProductAlertStockResourceModel $productAlertStockResourceModel,
        GuestProductAlertFactory $guestProductAlertFactory,
        GuestProductAlertResourceModel $guestProductAlertResourceModel,
        FormKeyValidator $formKeyValidator,
        CustomerSession $customerSession,
        Context $context
    ) {
        parent::__construct($context);

        $this->productAlertStockFactory = $productAlertStockFactory;
        $this->productAlertStockResourceModel = $productAlertStockResourceModel;
        $this->guestProductAlertFactory = $guestProductAlertFactory;
        $this->guestProductAlertResourceModel = $guestProductAlertResourceModel;
        $this->formKeyValidator = $formKeyValidator;
        $this->customerSession = $customerSession;
        $this->resultFactory = $context->getResultFactory();
        $this->storeManager = $storeManager;
    }

    /**
     * @return \Magento\Framework\App\ResponseInterface|\Magento\Framework\Controller\ResultInterface
     */
    public function execute()
    {
        if (!$this->formKeyValidator->validate($this->getRequest())) {
            $responseContent = $this->getDefaultErrorResponse();

            return $this->setResponseContent($responseContent);
        }

        if ($postData = $this->getRequest()->getParams()) {
            try {
                // Try and set the guest or normal product alert
                $isLoggedIn = $this->getRequest()->getParam(self::POST_IS_LOGGED_IN);
                if ($isLoggedIn === 'true') {
                    if (!$this->checkProductIdParmeter()) {
                        $responseContent = $this->getDefaultErrorResponse();
                        return $this->setResponseContent($responseContent);
                    }

                    $responseContent = $this->setProductAlert($postData);
                } else {
                    //  If we don't have a productID or a customer email, return an error
                    if (!$this->checkRequiredParameters()) {
                        $responseContent = $this->getDefaultErrorResponse();
                        return $this->setResponseContent($responseContent);
                    }

                    $responseContent = $this->setGuestProductAlert($postData);
                }
            } catch (\Exception $e) {
                $responseContent = $this->getDefaultErrorResponse();
            }

        } else {
            $responseContent = $this->getDefaultErrorResponse();
        }

        return $this->setResponseContent($responseContent);
    }

    /**
     * @return bool
     */
    private function checkProductIdParmeter(): bool
    {
        $productId = $this->getRequest()->getParam(self::POST_PRODUCT_ID);
        if (!$productId) {
            return false;
        }

        return true;

    }

    /**
     * Check if the required parameters for this controller are available in the request
     *
     * @return bool
     */
    private function checkRequiredParameters(): bool
    {
        $productId = $this->getRequest()->getParam(self::POST_PRODUCT_ID);
        $emailAddress = $this->getRequest()->getParam(self::POST_EMAIL);

        if (!$productId || !$emailAddress){
            return false;
        }

        return true;
    }

    /**
     * @param $postData
     *
     * @return array
     * @throws \Exception
     */
    private function setProductAlert($postData): array
    {
        /** @var \Magento\ProductAlert\Model\StockFactory $productAlert */
        $productAlert = $this->productAlertStockFactory->create();

        if ($this->checkIfAlertExists(
                $productAlert,
                $this->customerSession->getCustomerId(),
                $postData[self::POST_PRODUCT_ID]) > 0) {

            $responseContent = [
                'errors' => array_values([
                    'detail' => __('This email already has an alert set for this product.'),
                ])
            ];
            return $responseContent;
        }

        $productAlert->addData([
            self::PRODUCT_ALERT_CUSTOMER_ID => $this->customerSession->getCustomerId(),
            self::PRODUCT_ALERT_PRODUCT_ID => $postData[self::PRODUCT_ALERT_PRODUCT_ID],
            self::PRODUCT_ALERT_WEBSITE_ID => $this->storeManager->getStore()->getWebsiteId(),
        ]);

        $this->productAlertStockResourceModel->save($productAlert);

        return $this->defaultSuccessResponse;
    }

    /**
     * @param $postData
     *
     * @return array
     * @throws \Exception
     */
    private function setGuestProductAlert($postData): array
    {
        /** @var \Space48\GuestProductAlert\Model\GuestProductAlert $guestProductAlert */
        $guestProductAlert = $this->guestProductAlertFactory->create();

        if ($this->checkIfGuestAlertExists(
                $guestProductAlert,
                $postData[self::POST_EMAIL],
                $postData[self::POST_PRODUCT_ID]) > 0) {

            $responseContent = [
                'errors' => array_values([
                    'detail' => __('This email already has an alert set for this product.'),
                ])
            ];

            return $responseContent;
        }

        $guestProductAlert->addData([
            \Space48\GuestProductAlert\Model\GuestProductAlert::ALERT_CUSTOMER_EMAIL => $postData[self::POST_EMAIL],
            \Space48\GuestProductAlert\Model\GuestProductAlert::ALERT_PRODUCT_ID => $postData[self::POST_PRODUCT_ID],
            \Space48\GuestProductAlert\Model\GuestProductAlert::ALERT_WEBSITE_ID => $this->storeManager->getStore()->getWebsiteId(),
        ]);

        $this->guestProductAlertResourceModel->save($guestProductAlert);

        return $this->defaultSuccessResponse;
    }

    /**
     * @param $responseContent
     *
     * @return \Magento\Framework\Controller\ResultInterface
     */
    private function setResponseContent($responseContent): \Magento\Framework\Controller\ResultInterface
    {
        $resultJson = $this->resultFactory->create($this->resultFactory::TYPE_JSON);
        $resultJson->setData($responseContent);

        return $resultJson;
    }

    /**
     * @param $productAlert
     * @param $customerId
     * @param $productId
     *
     * @return int
     */
    private function checkIfAlertExists($productAlert, $customerId, $productId): int
    {
        $collection = $productAlert->getCollection();
        $collection->addFieldToFilter('customer_id', array('eq' => $customerId));
        $collection->addFieldToFilter('product_id', array('eq' => $productId));
        $collection->addFieldToFilter('send_count', array('eq' => 0));

        return $collection->getSize();
    }

    /**
     * @param $guestProductAlert
     * @param $customerEmail
     * @param $productId
     *
     * @return int
     */
    private function checkIfGuestAlertExists($guestProductAlert, $customerEmail, $productId): int
    {
        $collection = $guestProductAlert->getCollection();
        $collection->addFieldToFilter('customer_email', array('eq' => $customerEmail));
        $collection->addFieldToFilter('product_id', array('eq' => $productId));

        return $collection->getSize();
    }

    /**
     * @return array
     */
    private function getDefaultErrorResponse(): array
    {
        return [
            'errors' => array_values([
                'detail' => __('There was a problem setting the alert. Please try again later'),
            ])
        ];
    }
}
