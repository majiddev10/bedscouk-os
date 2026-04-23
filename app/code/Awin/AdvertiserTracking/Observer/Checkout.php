<?php

namespace Awin\AdvertiserTracking\Observer;

use Magento\Framework\MessageQueue\PublisherInterface;
use Psr\Log\LoggerInterface;

class Checkout implements \Magento\Framework\Event\ObserverInterface
{
    protected $_cookieHandler;
    protected $_curl;
    protected $_scopeConfig;
    protected $_productRepository;

    protected $_categoryRepository;
    protected $logger;
    /**
     * @var PublisherInterface
     */
    private $publisher;

    public function __construct(
        \Awin\AdvertiserTracking\Cookie\CookieHandler $cookieHandler,
        \Magento\Framework\HTTP\Client\Curl $curl,
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\MessageQueue\PublisherInterface $publisher,
        \Magento\Catalog\Api\ProductRepositoryInterface $productRepository,
        \Magento\Catalog\Api\CategoryRepositoryInterface $categoryRepository,
        LoggerInterface $logger)
    {
        $this->_cookieHandler = $cookieHandler;
        $this->_curl = $curl;
        $this->_scopeConfig = $scopeConfig;
        $this->publisher = $publisher;
        $this->_productRepository = $productRepository;
        $this->_categoryRepository = $categoryRepository;
        $this->logger = $logger;
    }

    public function execute(\Magento\Framework\Event\Observer $observer)
    {
        $order = $observer->getEvent()->getOrder();

        if(isset($order))
        {
            $cks_from_cookie = $this->_cookieHandler->get("adv_awc");
            if ($cks_from_cookie && strlen($cks_from_cookie) == 0)
            {
                $cks_from_cookie = "";
            }

            $channel_from_cookie = $this->_cookieHandler->get("source");
            if($channel_from_cookie && strlen($channel_from_cookie) == 0)
            {
                $channel_from_cookie = "aw";
            }

            $url = $this->get_server_to_server_url($order, $cks_from_cookie, $channel_from_cookie);

            try {
                $this->publisher->publish('awin.s2s', $url);
            } catch (\Exception $e) {
                $this->logger->error("publish failed -> " . $e->getMessage());
            }
        }
    }

    public function get_server_to_server_url($order, $awc, $channel)
    {
        $advertiserId = $this->_scopeConfig->getValue('awin_settings/general/awin_advertiser_id', \Magento\Store\Model\ScopeInterface:: SCOPE_STORE);

        $orderId = $order->getRealOrderId();
        $grandTotal = $order->getGrandTotal();
        $taxTotal = $order->getTaxAmount();
        $shippingCost = $order->getShippingAmount();
        $totalAmount = $grandTotal - $shippingCost - $taxTotal;

        $couponCode = $order->getCouponCode();
        if(!$couponCode){
            $couponCode = $order->getDiscountDescription();
        }
        $voucher = '';
        if($couponCode){
            $voucher = urlencode($couponCode);
        }

        $currency =  $order->getGlobalCurrencyCode();
        $p1 = 'magento2Module_1.3.3';

        $bds = [];

        $items = $order->getAllItems();

        foreach ($items as $item) {
            $productType = $item->getProductType();

            if($productType !== 'configurable') {
                $itemSku = $item->getSku();
                $itemProductId = urlencode($item->getProductId());
                $itemProductName = urlencode($item->getName() . ' ' . $item->getProductType());
                $category = $this->getProductCategories($item->getProductId());
                $itemCategory = $category ? urlencode($category) : "";
                $itemQuantity = $item->getQtyOrdered();
                $itemPrice = $item->getProduct()->getFinalPrice($itemQuantity, $item->getProduct()->getPrice());

                $bds[] =  "AW:P|{$advertiserId}|{$orderId}|{$itemProductId}|{$itemProductName}|{$itemPrice}|{$itemQuantity}|{$itemSku}|DEFAULT|{$itemCategory}";
            }
        }

        $fallback_url = "https://awin1.com/sread.php?tt=ss&tv=2&cks={$awc}&merchant={$advertiserId}&amount={$totalAmount}&ch={$channel}&cr={$currency}&parts=DEFAULT:{$totalAmount}&ref={$orderId}&vc={$voucher}&p1={$p1}&testmode=0";

        foreach ($bds as $key => $value) {
            $fallback_url .= "&bd[{$key}]={$value}";
        }

        return $fallback_url;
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
            $this->logger->error("Checkout failed: " . $e->getMessage());
        }
    }

}