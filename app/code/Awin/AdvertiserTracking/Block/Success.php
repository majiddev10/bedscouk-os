<?php

namespace Awin\AdvertiserTracking\Block;

use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;

class Success extends \Magento\Checkout\Block\Onepage\Success
{

    protected $orderItemsDetails;
    protected $_cookieHandler;
    protected $_productRepository;

    protected $_categoryRepository;

    protected $logger;

    public function __construct(
        \Magento\Framework\View\Element\Template\Context $context,
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Sales\Model\Order\Config $orderConfig,
        \Magento\Framework\App\Http\Context $httpContext,
        \Magento\Sales\Model\Order $orderItemsDetails,
        \Awin\AdvertiserTracking\Cookie\CookieHandler $cookieHandler,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Catalog\Api\CategoryRepositoryInterface $categoryRepository,
        \Magento\Sales\Model\ResourceModel\Order\CollectionFactory $orderCollectionFactory,
        LoggerInterface $logger,
        array $data = []
    ) {
        parent::__construct($context, $checkoutSession, $orderConfig, $httpContext, $data);
        $this->orderItemsDetails = $orderItemsDetails;
        $this->_cookieHandler = $cookieHandler;
        $this->_productRepository = $productRepository;
        $this->_categoryRepository = $categoryRepository;
        $this->_orderCollectionFactory = $orderCollectionFactory;
        $this->logger = $logger;
    }

    public function isFirstOrder()
    {
        $order = $this->getOrderItemsDetails();

        if (empty($order->getCustomerId())) {
            // If there is no customer id we have a guest customer
            return true;
        }

        $orderCollection = $this->_orderCollectionFactory->create();
        $orderCollection->addFieldToFilter('customer_id', $order->getCustomerId());
        $orderCollection->addAttributeToSort('created_at', 'ASC');
        $firstOrder = $orderCollection->getFirstItem();

        if ($firstOrder->getId() == $order->getId()) {
            // The order is indeed the customer's first
            return true;
        } else {
            // The customer has placed orders before this one
            return false;
        }
    }

    public function getProductCategories($productId)
    {
        try{
            $product = $this->_productRepository->getById($productId);
            $categoryIds = $product->getCategoryIds();

            $categories = [];
            foreach ($categoryIds as $categoryId) {
                $category = $this->_categoryRepository->get($categoryId);
                $categories[] = $category->getName();
            }

            return implode('-',$categories);
        }
        catch(\Exception $e){
            $this->logger->error("Failed to get product categories: " . $e->getMessage());
        }
    }

    public function getOrderItemsDetails()
    {
        try{
            $IncrementId  = $this->_checkoutSession->getLastRealOrder()->getIncrementId();
            $order = $this->orderItemsDetails->loadByIncrementId($IncrementId);
            return $order;
        }
        catch(\Exception $e){
            // ignnored
        }
    }

    public function getChannelParameterValue()
    {
        try{
            $cookieChannel = $this->_cookieHandler->get('source');
            if($cookieChannel && strlen($cookieChannel) > 0){
                return $cookieChannel;
            }
        }catch(\Exception $e)
        {
           // ignnored
        }
        return 'aw';
    }
}