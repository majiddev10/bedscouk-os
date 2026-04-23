<?php

namespace Focus\Payoneer\Http;

use GuzzleHttp\Client;
use GuzzleHttp\ClientFactory;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\ResponseFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Webapi\Rest\Request;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Api\Data\AddressInterface;
use Magento\Checkout\Model\Cart;
use Focus\Payoneer\Logger\NotificationLogger;
use Psr\Log\LoggerInterface;

/**
 * Class PayoneerClient to manage API client communication
 */
class PayoneerClient
{

    /**
     * @var ResponseFactory
     */
    protected $responseFactory;

    /**
     * @var ClientFactory
     */
    protected $clientFactory;

    /**
     * @var array <mixed>
     */
    protected $handlers = [];
    private CheckoutSession $checkoutSession;
    private Cart $cart;
    private NotificationLogger $notificationLogger;
    private LoggerInterface $logger;

    /**
     * PayoneerClient constructor.
     * @param ClientFactory $clientFactory
     * @param ResponseFactory $responseFactory
     * @param CheckoutSession $checkoutSession
     * @param Cart $cart
     * @param NotificationLogger $notificationLogger
     * @param LoggerInterface $logger
     */
    public function __construct(
        ClientFactory $clientFactory,
        ResponseFactory $responseFactory,
        CheckoutSession $checkoutSession,
        Cart $cart,
        NotificationLogger $notificationLogger,
        LoggerInterface $logger
    ) {
        $this->clientFactory = $clientFactory;
        $this->responseFactory = $responseFactory;
        $this->checkoutSession = $checkoutSession;
        $this->cart = $cart;
        $this->notificationLogger = $notificationLogger;
        $this->logger = $logger;
    }

    /**
     * @param int|string $method
     * @param string $hostname
     * @param string $endpoint
     * @param array <mixed> $options
     * @return mixed
     */
    public function send(
        $method,
        $hostname,
        $endpoint,
        array $options = []
    ) {
        $response = $this->doRequest($hostname, $endpoint, $options, $method);
        $responseBody = $response->getBody();
        $responseBody->rewind();
        $responseObject = new \Magento\Framework\DataObject();
        $responseObject->setData('status', $response->getStatusCode());
        $responseObject->setData('reason', $response->getReasonPhrase());
        $responseObject->setData('response', json_decode($responseBody->getContents(), true));
        return $responseObject;
    }

    /**
     * Do API request with provided params
     *
     * @param string $hostname
     * @param string $endpoint
     * @param array <mixed> $options
     * @param string|int $requestMethod
     * @return mixed
     */
    private function doRequest(
        $hostname,
        $endpoint,
        $options = [],
        $requestMethod = Request::HTTP_METHOD_GET
    ) {
        try {
            $uriEndpoint = $hostname . $endpoint;
            $client = $this->clientFactory->create(['config' => [
                'base_uri' => $hostname
            ]]);

            //verifing if shipping address is existed
            $shippingAddressVerify = $this->verifyKeysAndValues($options['json']['customer']['addresses'] , "shipping");
            if(!$shippingAddressVerify){
                $quoteCart = $this->cart->getQuote(); // Directly get the quote from Cart model
                $options['json']['customer']['addresses']['shipping'] = $this->updateAddresses($options, 'shipping', $quoteCart);
            }
            //verifing if billing address is existed
            $billingAddressVerify = $this->verifyKeysAndValues($options['json']['customer']['addresses'] , "billing");
            if(!$billingAddressVerify){
                $quoteCart = $this->cart->getQuote(); // Directly get the quote from Cart model
                $options['json']['customer']['addresses']['billing'] = $this->updateAddresses($options, 'billing', $quoteCart);
            }
            //check again if the shipping address exists
            if(!isset($options['json']['customer']['addresses']['shipping']) || !is_array($options['json']['customer']['addresses']['shipping'])){
                $isShippingSet = $this->verifyKeysAndValues($options['json']['customer']['addresses'],"shipping");
                if(!$isShippingSet){
                    $options['json']['customer']['addresses']['shipping'] = $options['json']['customer']['addresses']['billing'];
                }
            }
            $this->notificationLogger->info("your option data inside notification logger is");
            $this->notificationLogger->info("order info for payoneer ".json_encode($options));
            $this->logger->info("your payoneer order data inside system logger is");
            $this->logger->info("order info for payoneer".json_encode($options));
            $response = $client->request(
                (string)$requestMethod,
                $uriEndpoint,
                $options
            );
        } catch (GuzzleException $exception) {
            $this->notificationLogger->error($exception->getMessage());
            $this->logger->error($exception->getMessage());
            $response = $this->responseFactory->create([
                'status' => $exception->getCode(),
                'reason' => $exception->getMessage()
            ]);
        }
        return $response;
    }

    /**
     * @throws NoSuchEntityException
     * @throws LocalizedException
     */
    private function updateAddresses($options, $address, $quoteCart)
    {
        $quote = $this->checkoutSession->getQuote();
        $addressData = $optionData = $cartAddress = $cartData = null;
        if($address == 'billing') {
            /** @var AddressInterface $billingAddress */
            $checkoutAddress = $quote->getBillingAddress();  //billing address from checkout session
            $addressData = $checkoutAddress->getData();
            $cartAddress = $quoteCart->getBillingAddress(); //billing address from cart quote
            $cartData = $cartAddress->getData();
            $optionData = $options['json']['customer']['addresses']['billing'];

        } else {
            /** @var AddressInterface $shippingAddress */
            $checkoutAddress = $quote->getShippingAddress(); //shipping address from checkout session
            $addressData = $checkoutAddress->getData();
            $cartAddress = $quoteCart->getShippingAddress(); //shipping address from cart quote
            $cartData = $cartAddress->getData();
            $optionData = $options['json']['customer']['addresses']['shipping'];
        }
        if($addressData != null || $cartData != null) {
            if(!isset($optionData['street'])) {
                if(is_array($checkoutAddress->getStreet()) && isset($checkoutAddress->getStreet()[0])) {
                    $optionData['street'] = $checkoutAddress->getStreet()[0];
                } elseif (is_array($cartAddress->getStreet() && isset($cartAddress->getStreet()[0]))) {
                    $optionData['street'] = $cartAddress->getStreet()[0];
                }
            }
            if (!isset($optionData['houseNumber'])) {
                if(is_array($checkoutAddress->getStreet()) && isset($checkoutAddress->getStreet()[1])) {
                    $optionData['houseNumber'] = $checkoutAddress->getStreet()[1];
                } elseif (is_array($cartAddress->getStreet()) && isset($cartAddress->getStreet()[1])){
                    $optionData['houseNumber'] = $cartAddress->getStreet()[1];
                } else{
                    $optionData['houseNumber'] = "N/A";
                }
            }
            if(!isset($optionData['zip'])){
                if(isset($addressData['postcode'])) {
                    $optionData['zip'] = $addressData['postcode'];
                } elseif (isset($cartData['postcode'])){
                    $optionData['zip'] = $cartData['postcode'];
                }
            }
            if(!isset($optionData['city'])){
                if(isset($addressData['city'])) {
                    $optionData['city'] = $addressData['city'];
                } elseif (isset($cartData['city'])){
                    $optionData['city'] = $cartData['city'];
                }
            }
            if(!isset($optionData['state'])){
                if(isset($addressData['region'])) {
                    $optionData['state'] = $addressData['region'];
                } elseif (isset($cartData['region'])){
                    $optionData['state'] = $cartData['region'];
                }
            }
            if(!isset($optionData['country'])){
                if(isset($addressData['country_id'])) {
                    $optionData['country'] = $addressData['country_id'];
                } elseif(isset($cartData['country_id'])){
                    $optionData['country'] = $cartData['country_id'];
                }
            }
            if(!isset($optionData['name']) && !isset($optionData['name']['firstName'])) {
                if(isset($addressData['firstname'])) {
                    $optionData['name']['firstName'] = $addressData['firstname'];
                } elseif(isset($cartData['firstname'])){
                    $optionData['name']['firstName'] = $cartData['firstname'];
                }
            }
            if(!isset($optionData['name']) && !isset($optionData['name']['lastName'])) {
                if(isset($addressData['lastname'])) {
                    $optionData['name']['lastName'] = $addressData['lastname'] ?: $cartData['lastname'];
                } elseif (isset($cartData['lastname'])){
                    $optionData['name']['lastName'] = $cartData['lastname'];
                }
            }
        }
        return $optionData;
    }

    private function verifyKeysAndValues($addresses, $addressType)
    {
        $optionData = $addresses[$addressType];
        if(isset($optionData['street']) && isset($optionData['houseNumber']) && isset($optionData['zip']) && isset($optionData['city']) && isset($optionData['state']) && isset($optionData['country']) && (isset($optionData['name']) && isset($optionData['name']['firstName'])) && (isset($optionData['name']) && isset($optionData['name']['lastName']))){
           return true;
        } else {
            return false;
        }
    }
}
