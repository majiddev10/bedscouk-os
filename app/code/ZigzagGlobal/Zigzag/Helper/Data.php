<?php
/**
 * ZigZag data helper.
 *
 * @category    ZigzagGlobal
 *
 * @author      ZigzagGlobal Magento Team
 */

namespace ZigzagGlobal\Zigzag\Helper;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use Magento\CatalogInventory\Model\Stock\StockItemRepository;
use Magento\Framework\App\Helper\Context;
use Magento\Sales\Model\Order;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use ZigzagGlobal\Zigzag\Logger\Logger;

class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    protected $_scopeConfig;
    protected $_logger;
    protected $_objectManager;
    protected $_orderFactory;
    protected $_http;
    /**
     * @var Order
     */
    protected $_orderModel;

    /**
     * @var Product
     */
    protected $_product;

    /**
     * @var Category
     */
    protected $_category;

    /**
     * @var StoreManagerInterface
     */
    protected $_storeManager;
    protected $_cartRepositoryInterface;
    protected $_cartManagementInterface;

    // XML PATHS
    /**
     * Path to store config Zigzag api username.
     *
     * @var string
     */
    const XML_PATH_API_USERNAME = 'zigzagglobal/zigzag_api_group/zigzagglobal_api_username';

    /**
     * Path to store config Zigzag api password.
     *
     * @var string
     */
    const XML_PATH_API_PASSWORD = 'zigzagglobal/zigzag_api_group/zigzagglobal_api_password';

    /**
     * Path to store config Zigzag api access token url.
     *
     * @var string
     */
    const XML_PATH_TOKEN_URL = 'zigzagglobal/zigzag_api_group/zigzagglobal_zigzag_token_url';

    /**
     * Path to store config Zigzag api put retailer orders url.
     *
     * @var string
     */
    const XML_PATH_RETAILER_ORDERS_URL = 'zigzagglobal/zigzag_api_group/zigzagglobal_zigzag_retailer_order_url';

    /**
     * Path to store config Zigzag if store config is enable.
     *
     * @var string
     */
    const XML_PATH_EXTENSION_ENABLE = 'zigzagglobal/retailer_group/enable';

    /**
     * Path to store config Retailer's Name, required field.
     *
     * @var string
     */
    const XML_PATH_RETAILER_NAME = 'zigzagglobal/retailer_group/name_input';

    /**
     * Path to store config Retailer Code, provided by zigzag.
     *
     * @var string
     */
    const XML_PATH_RETAILER_CODE = 'zigzagglobal/retailer_group/code_input';

    /**
     * Path to store config Retailer's Country.
     *
     * @var string
     */
    const XML_PATH_RETAILER_COUNTRY = 'zigzagglobal/retailer_group/country_input';

    /**
     * Path to store config Retailer's City.
     *
     * @var string
     */
    const XML_PATH_RETAILER_CITY = 'zigzagglobal/retailer_group/city_input';

    /**
     * Path to store config Retailer's STATE.
     *
     * @var string
     */
    const XML_PATH_RETAILER_STATE = 'zigzagglobal/retailer_group/state_input';

    /**
     * Path to store config Retailer's Address,field 1.
     *
     * @var string
     */
    const XML_PATH_RETAILER_ADDRESS1 = 'zigzagglobal/retailer_group/street_input1';

    /**
     * Path to store config Retailer's Address, field 2.
     *
     * @var string
     */
    const XML_PATH_RETAILER_ADDRESS2 = 'zigzagglobal/retailer_group/street_input2';

    /**
     * Path to store config Retailer's Address, field 3.
     *
     * @var string
     */
    const XML_PATH_RETAILER_ADDRESS3 = 'zigzagglobal/retailer_group/street_input3';

    /**
     * Path to store config Retailer's Building Number,.
     *
     * @var string
     */
    const XML_PATH_RETAILER_BUILDING = 'zigzagglobal/retailer_group/building_input';

    /**
     * Path to store config Retailer's Address ZipCode,.
     *
     * @var string
     */
    const XML_PATH_RETAILER_ZIPCODE = 'zigzagglobal/retailer_group/zipcode_input';

    /**
     * Path to store config Retailer's Phone,.
     *
     * @var string
     */
    const XML_PATH_RETAILER_PHONE = 'zigzagglobal/retailer_group/phone_input';

    /**
     * Path to store config Retailer's Account Name, required field.
     *
     * @var string
     */
    const XML_PATH_ACCOUNT_NAME = 'zigzagglobal/retailer_group/zigzagglobal_account_input';

    /**
     * Path to store config Order Service Type,.
     *
     * @var string
     */
    const XML_PATH_SERVICE_TYPE = 'zigzagglobal/retailer_group/zigzagglobal_service_input';

    /**
     * Path to store config COUNTRY OF ORIGIN CODE,.
     *
     * @var string
     */
    const XML_PATH_COUNTRY_OF_ORIGIN = 'zigzagglobal/retailer_group/zigzagglobal_country_of_origin_input';

    /**
     * Path to store config if debug mode is enable,.
     *
     * @var string
     */
    const XML_PATH_DEBUG_MODE = 'zigzagglobal/debug_group/enable_logs';

    // Global variables

    /**
     * extension enable or not (1/0).
     *
     * @var int
     */
    protected $_enable;

    /**
     * debug mode enable or not (1/0).
     *
     * @var int
     */
    protected $_debug;

    /**
     * zigzag api username.
     *
     * @var string
     */
    protected $_api_username;

    /**
     * zigzag api password.
     *
     * @var string
     */
    protected $_api_password;

    /**
     * zigzag api access token url.
     *
     * @var string
     */
    protected $_token_url;

    /**
     * retailer name.
     *
     * @var string
     */
    protected $_retailer_name;

    /**
     * retailer code.
     *
     * @var string
     */
    protected $_retailer_code;

    /**
     * retailer country.
     *
     * @var string
     */
    protected $_retailer_country;

    /**
     * retailer city.
     *
     * @var string
     */
    protected $_retailer_city;

    /**
     * retailer state.
     *
     * @var string
     */
    protected $_retailer_state;

    /**
     * retailer address, field1.
     *
     * @var string
     */
    protected $_retailer_address1;

    /**
     * retailer address, field2.
     *
     * @var string
     */
    protected $_retailer_address2;

    /**
     * retailer address, field3.
     *
     * @var string
     */
    protected $_retailer_address3;

    /**
     * retailer address, building no.
     *
     * @var string
     */
    protected $_retailer_building;

    /**
     * retailer state zipcode.
     *
     * @var string
     */
    protected $_retailer_zipcode;

    /**
     * retailer's phone number.
     *
     * @var string
     */
    protected $_retailer_phone;

    /**
     * retailer account name, required field.
     *
     * @var string
     */
    protected $_account_name;

    /**
     * retailer order service type.
     *
     * @var string
     */
    protected $_service_type;

    /**
     * retailer country of origin code.
     *
     * @var string
     */
    protected $_country_of_origin_code;

    /**
     * zigzag api put retailer orders url.
     *
     * @var string
     */
    protected $_retailer_orders_url;

    protected $_stockItemRepository;

    protected $_optionalFieldsCode;

    public function __construct(
        Context $context,
        Order $order,
        Product $product,
        Category $category,
        StoreManagerInterface $storeManager,
        Logger $logger,
        StockItemRepository $stockItemRepository
    ) {
        parent::__construct($context);
        $this->_logger = $logger;
        $this->_orderModel = $order;
        $this->_product = $product;
        $this->_category = $category;
        $this->_storeManager = $storeManager;
        $this->_stockItemRepository = $stockItemRepository;
        $this->_scopeConfig = $context->getScopeConfig();
        $this->_optionalFieldsCode = [
            'masterSku' => 'master_sku',
            'gender' => 'gender',
            'age' => 'age',
            'weight' => 'weight',
            'width' => 'width',
            'height' => 'height',
            'rrp' => 'rrp',
            'sellingPrice' => 'selling_price',
            'costPrice' => 'cost_price',
            'brand' => 'brand',
            'googleProductCategory' => 'google_product_category',
            'mpn' => 'mpm',
            'hsCode' => 'hs_code',
            'importHsCode' => 'import_hs_code',
            'countryOfOrigin' => 'country_of_origin',
            'countryOfManufacture' => 'country_of_manufacture',
            'dutyPaid' => 'duty_paid',
            'dutyPaidValue' => 'duty_paid_value',
            'vatValue' => 'vat_value',
            'condition' => 'condition',
            'color' => 'color',
            'size' => 'size',
            'GTIN' => 'gtin',
        ];

        $this->_objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $this->_enable = $this->_scopeConfig->getValue(self::XML_PATH_EXTENSION_ENABLE, ScopeInterface::SCOPE_STORE);
        $this->_debug = $this->_scopeConfig->getValue(self::XML_PATH_DEBUG_MODE, ScopeInterface::SCOPE_STORE);
        $this->_api_username = $this->_scopeConfig->getValue(self::XML_PATH_API_USERNAME, ScopeInterface::SCOPE_STORE);
        $this->_api_password = $this->_scopeConfig->getValue(self::XML_PATH_API_PASSWORD, ScopeInterface::SCOPE_STORE);
        $this->_token_url = $this->_scopeConfig->getValue(self::XML_PATH_TOKEN_URL, ScopeInterface::SCOPE_STORE);
        $this->_retailer_name = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_NAME, ScopeInterface::SCOPE_STORE);
        $this->_retailer_code = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_CODE, ScopeInterface::SCOPE_STORE);
        $this->_retailer_country = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_COUNTRY, ScopeInterface::SCOPE_STORE);
        $this->_retailer_city = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_CITY, ScopeInterface::SCOPE_STORE);
        $this->_retailer_state = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_STATE, ScopeInterface::SCOPE_STORE);
        $this->_retailer_address1 = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_ADDRESS1, ScopeInterface::SCOPE_STORE);
        $this->_retailer_address2 = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_ADDRESS2, ScopeInterface::SCOPE_STORE);
        $this->_retailer_address3 = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_ADDRESS3, ScopeInterface::SCOPE_STORE);
        $this->_retailer_building = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_BUILDING, ScopeInterface::SCOPE_STORE);
        $this->_retailer_zipcode = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_ZIPCODE, ScopeInterface::SCOPE_STORE);
        $this->_retailer_phone = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_PHONE, ScopeInterface::SCOPE_STORE);
        $this->_account_name = $this->_scopeConfig->getValue(self::XML_PATH_ACCOUNT_NAME, ScopeInterface::SCOPE_STORE);
        $this->_service_type = $this->_scopeConfig->getValue(self::XML_PATH_SERVICE_TYPE, ScopeInterface::SCOPE_STORE);
        $this->_country_of_origin_code = $this->_scopeConfig->getValue(self::XML_PATH_COUNTRY_OF_ORIGIN, ScopeInterface::SCOPE_STORE);
        $this->_retailer_orders_url = $this->_scopeConfig->getValue(self::XML_PATH_RETAILER_ORDERS_URL, ScopeInterface::SCOPE_STORE);
    }

    /**
     * Return request headers.
     *
     * @uses api_username, api_password and token_url
     *
     * @return array
     */
    public function getAccessToken()
    {
        $data = [
            'Username' => $this->_api_username,
            'Password' => $this->_api_password,
        ];
        $data = json_encode($data);
        $handle = curl_init();
        $config = [
            'Cache-Control' => 'no-cache',
            'Content-Type' => 'application/json',
        ];
        $config = json_encode($config);
        curl_setopt_array($handle, [
            CURLOPT_URL => $this->_token_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => [
                'Cache-Control: no-cache',
                'Content-Type: application/json',
            ],
        ]);
        $curl_response = curl_exec($handle);
        curl_close($handle);
        $auth_object = json_decode($curl_response);
        try {
            if ($auth_object != null) {
                $tok = $auth_object->data;
            } else {
                $tok = '';
            }
        } catch (\Exception $e) {
            $this->createLogs('SERVER ISSUE');
        }
        $headers = [
            'Cache-Control: no-cache',
            'Content-Type: application/json',
            'Authorization: Bearer '.$tok,
        ];

        return $headers;
    }

    /**
     * Return zigzag order identifier
     * This function will create JSON from order data
     * and then sends JSON data to Zigzag Portal.
     *
     * @param array|Mage_Sales_Model_Order $order
     *
     * @uses order data
     *
     * @return string
     */
    public function getOrderJson($order)
    {
        try {
            if ($this->checkEnable() == true) {
                $order_id = $order->getIncrementId();
                $this->createLogs('1. starting to create order json '.$order_id);
                $this->createLogs('1. getOrderJson function call for order id '.$order_id);
                if ($order->getBillingAddress() == null) {
                    $this->createLogs('1a. Billing Address not set for order id '.$order_id);
                    $this->updateStatusNote('', $order, 'Billing Address not set for order id ', '');

                    return 'N/A';
                } elseif ($order->getShippingAddress() == null) {
                    $this->createLogs('1a. Shipping Address not set for order id '.$order_id);
                    $this->updateStatusNote('', $order, 'Shipping Address not set for order id ', '');

                    return 'N/A';
                }
                $shipping_method = $order->getShippingDescription();
                $currency_code = $order->getOrderCurrencyCode();
                $order_date = $order->getCreatedAt();
                $website_weight = $order->getWeight();
                $shipping_cost = $order->getShippingAmount();
                if ($website_weight <= 0) {
                    $website_weight = 0.5;
                }
                $source = 'Magento';
                $order_shipping_cost = $order->getShippingAmount();
                $order_total = $order->getGrandTotal();
                $tracking_numbers = $this->getTrackingNumbers($order);
                //Customer Info
                $customer_name = $order->getCustomerName();
                $customer_email = $order->getCustomerEmail();

                //Customer Billing Data
                $billingAddress = $order->getBillingAddress();
                $billingStreetAddress = $billingAddress->getStreet(1);
                if (isset($billingStreetAddress[1])) {
                    $billingStreetAddress = $billingStreetAddress[0].$billingStreetAddress[1];
                } else {
                    $billingStreetAddress = $billingStreetAddress[0];
                }

                $billing_telephone = $billingAddress->getTelephone();
                $billing_city = $billingAddress->getCity();
                $billing_country_code = $billingAddress->getCountryId();
                $billing_postcode = $billingAddress->getPostcode();
                $billing_firstname = $billingAddress->getFirstname();
                $billing_lastname = $billingAddress->getLastname();
                $billing_email = $billingAddress->getEmail();
                $billing_state = $billingAddress->getRegion();

                //Customer Shipping Data
                $shippingAddress = $order->getShippingAddress();
                $shippingStreetAddress = $shippingAddress ? $shippingAddress->getStreet(1) : '';
                if (isset($shippingStreetAddress[1])) {
                    $shippingStreetAddress = $shippingStreetAddress[0].$shippingStreetAddress[1];
                } else {
                    $shippingStreetAddress = $shippingStreetAddress ? $shippingStreetAddress[0] : '';
                }

                $shipping_telephone = $shippingAddress ? $shippingAddress->getTelephone() : '0';
                $shipping_telephone = $shipping_telephone ? $shipping_telephone : '0';
                $shipping_city = $shippingAddress ? $shippingAddress->getCity() : '';
                $shipping_country_code = $shippingAddress ? $shippingAddress->getCountryId() : '';
                $shipping_postcode = $shippingAddress ? $shippingAddress->getPostcode() : '';
                $shipping_firstname = $shippingAddress ? $shippingAddress->getFirstname() : '';
                $shipping_lastname = $shippingAddress ? $shippingAddress->getLastname() : '';
                $shipping_email = $shippingAddress ? $shippingAddress->getEmail() : '';
                $shipping_state = $shippingAddress ? $shippingAddress->getRegion() : '';

                if ($billing_email == '') {
                    $billing_email = $customer_email;
                }
                if ($shipping_email == '') {
                    $shipping_email = $billing_email;
                }

                //Order Item Data
                $order_items = [];
                $customs_description = null;
                foreach ($order->getAllItems() as $item) {
                    $item_details = [];
                    $product_id = $item->getProductId();
                    $product = $this->_objectManager->create('\Magento\Catalog\Model\Product')->load($product_id);
                    //$this->_product->load($product_id);
                    $item_color = '';
                    $item_size = '';
                    $item_color = substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['color']), 0, 50);
                    $item_size = substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['size']), 0, 50);
                    $product_url = $product->getUrlKey();
                    $this->createLogs('2. For order id '.$order_id.' Product type is '.$product->getTypeId());

                    if ($product->getTypeId() == 'simple') {
                        // setting item name of first item to customs description
                        if (!isset($customs_description)) {
                            $customs_description = substr($item->getName(), 0, 250);
                        }
                        if ($item->getData('row_total_incl_tax') != null) {
                            $price = $item->getData('row_total_incl_tax');
                        } else {
                            $price = 0;
                        }
                        $qty = $item->getQtyOrdered();
                        $price_items = doubleval($price);
                        $qty_cal = doubleval($qty);
                        $price_per_item = $price_items / $qty_cal;

                        $single_item_details = [];
                        $single_item_price_details = [];
                        $single_item_weight = $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['weight']);
                        if ($single_item_weight <= 0) {
                            $single_item_weight = '0.5';
                        }
                        $productDescription = substr($product->getDescription(), 0, 500) ? substr($product->getDescription(), 0, 500) : '';
                        $productDescription = preg_replace('/[^A-Za-z0-9\-]/', ' ', $productDescription);
                        $single_item_details[] = [
                    'itemTitle' => substr($item->getName(), 0, 250) ? substr($item->getName(), 0, 250) : '',
                    'productDescription' => $productDescription,
                    'gender' => substr($this->getProductCustomAttributeValue($product, 'gender'), 0, 50) ? substr($this->getProductCustomAttributeValue($product, 'gender'), 0, 50) : '',
                    'link' => $this->_storeManager->getStore()->getBaseUrl().$product_url,
                    'color' => substr($item_color, 0, 20) ? substr($item_color, 0, 20) : '',
                    'size' => substr($item_size, 0, 50) ? substr($item_size, 0, 50) : '',
                    'age' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['age']), 0, 50),
                    'weight' => $single_item_weight ? $single_item_weight : '0.5',
                    'width' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['width']),
                    'height' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['height']),
                    'length' => '',
                    'imageLink' => $this->getProductImage($product),
                    'CountryIso2Code' => $this->_country_of_origin_code,
                    'countryOfOriginIso2Code' => $this->_country_of_origin_code,
                ];
                        $single_item_price_details[] = [
                    'countryCode' => $this->_country_of_origin_code,
                    'rrp' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['rrp']),
                    'sellingPrice' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['sellingPrice']),
                    'shippingCost' => $order_shipping_cost,
                    'costPrice' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['costPrice']),
                ];
                        $item_weight = $item->getWeight();
                        if ($item_weight <= 0) {
                            $item_weight = '0.5';
                        }
                        $single_item = [
                    'sku' => substr($item->getSku(), 0, 50),
                    'masterSku' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['masterSku']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['masterSku']), 0, 50) : '',
                    'brand' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['brand']), 0, 200) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['brand']), 0, 200) : '',
                    'googleProductCategory' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['googleProductCategory']) ? $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['googleProductCategory']) : '',
                    'mpn' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['mpn']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['mpn']), 0, 50) : '',
                    'hsCode' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['hsCode']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['hsCode']), 0, 50) : '',
                    'importHsCode' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['importHsCode']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['importHsCode']), 0, 50) : '',
                    'countryOfOrigin' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['countryOfOrigin']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['countryOfOrigin']), 0, 50) : '',
                    'countryOfManufacture' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['countryOfManufacture']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['countryOfManufacture']), 0, 50) : '',
                    'dutyPaid' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['dutyPaid']) ? $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['dutyPaid']) : false,
                    'dutyPaidValue' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['dutyPaidValue']) ? number_format($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['dutyPaidValue']), 2) : 0,
                    'vatValue' => $this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['vatValue']) ? number_format($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['vatValue']), 2) : 0,
                    'condition' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['condition']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['condition']), 0, 50) : '',
                    'availability' => 'No',
                    'salePriceEffectiveDate' => $product->getSpecialFromDate(),
                    'price' => $price_per_item,
                    'quantity' => (int) $qty,
                    'GTIN' => substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['GTIN']), 0, 50) ? substr($this->getProductCustomAttributeValue($product, $this->_optionalFieldsCode['GTIN']), 0, 50) : '0',
                    'itemWeight' => $item_weight ? $item_weight : '0.5',
                    'eligibleForFreeShipping' => $item->getFreeShipping() ? true : false,
                    'productInformation' => $single_item_details,
                    'prices' => $single_item_price_details,
                ];
                        $order_items[] = $single_item;
                    } else {
                        $price = $item->getData('row_total_incl_tax');
                    }
                }

                //Retailer Details
                /*
                countryIso2Code is hard coded as zigzag only
                handling retailers from UK.
                 */
                $retailer_street_address = $this->_retailer_address1.$this->_retailer_address2.$this->_retailer_address3;
                $retailer_address_details = [
            'state' => substr($this->_retailer_state, 0, 50) ? substr($this->_retailer_state, 0, 50) : '',
            'streetAddress1' => substr($retailer_street_address, 0, 70) ? substr($retailer_street_address, 0, 70) : '',
            'streetAddress2' => substr($retailer_street_address, 70, 70) ? substr($retailer_street_address, 70, 70) : '',
            'streetAddress3' => substr($retailer_street_address, 140, 70) ? substr($retailer_street_address, 140, 70) : '',
            'zipCode' => substr($this->_retailer_zipcode, 0, 50),
            'phone' => substr($this->_retailer_phone, 0, 20),
            'city' => substr($this->_retailer_city, 0, 50),
            'countryIso2Code' => $this->_country_of_origin_code,
        ];
                // Order Shipping Address Details
                $shipping_address = [
            'state' => substr($shipping_state, 0, 50) ? substr($shipping_state, 0, 50) : '',
            'streetAddress1' => substr($shippingStreetAddress, 0, 70) ? substr($shippingStreetAddress, 0, 70) : '',
            'streetAddress2' => substr($shippingStreetAddress, 70, 70) ? substr($shippingStreetAddress, 70, 70) : '',
            'streetAddress3' => substr($shippingStreetAddress, 140, 70) ? substr($shippingStreetAddress, 140, 70) : '',
            'buildingNumber' => null,
            'zipCode' => substr($shipping_postcode, 0, 50),
            'phone' => substr($shipping_telephone, 0, 20),
            'city' => substr($shipping_city, 0, 50),
            'CountryIso2Code' => $shipping_country_code,
        ];
                // Order Shipping Details
                $shippingContact = [
            'address' => $shipping_address,
            'salutation' => '',
            'firstName' => substr($shipping_firstname, 0, 50),
            'lastName' => substr($shipping_lastname, 0, 50),
            'email' => substr($shipping_email, 0, 50),
        ];
                // Order Billing Address Details
                $billing_address = [
            'state' => substr($billing_state, 0, 50) ? substr($billing_state, 0, 50) : '',
            'streetAddress1' => substr($billingStreetAddress, 0, 70) ? substr($billingStreetAddress, 0, 70) : '',
            'streetAddress2' => substr($billingStreetAddress, 70, 70) ? substr($billingStreetAddress, 70, 70) : '',
            'streetAddress3' => substr($billingStreetAddress, 140, 70) ? substr($billingStreetAddress, 140, 70) : '',
            'buildingNumber' => null,
            'zipCode' => substr($billing_postcode, 0, 50),
            'phone' => substr($billing_telephone, 0, 20),
            'city' => substr($billing_city, 0, 20),
            'CountryIso2Code' => $billing_country_code,
        ];
                // Order Billing Details
                $billingContact = [
            'address' => $billing_address,
            'salutation' => '',
            'firstName' => substr($billing_firstname, 0, 50),
            'lastName' => substr($billing_lastname, 0, 50),
            'email' => substr($billing_email, 0, 50),
        ];

                $order_array = [
            'RetailerName' => substr($this->_retailer_name, 0, 50),
            'retailerCode' => substr($this->_retailer_code, 0, 5) ? substr($this->_retailer_code, 0, 5) : '',
            'retailerAddress' => $retailer_address_details,
            'Account' => substr($this->_account_name, 0, 50) ? substr($this->_account_name, 0, 50) : '',
            'orderDate' => $order_date,
            'shippingContact' => $shippingContact,
            'billingContact' => $billingContact,
            'email' => substr($customer_email, 0, 50) ? substr($customer_email, 0, 50) : '',
            'total' => $order_total,
            'totalWeight' => $website_weight,
            'currencyIso3Code' => $currency_code,
            'source' => $source,
            'externalReference' => null,
            'shippingCost' => $shipping_cost,
            'trackingNumber' => substr($tracking_numbers, 0, 250) ? substr($tracking_numbers, 0, 250) : '',
            'carrierName' => substr($shipping_method, 0, 50) ? substr($shipping_method, 0, 50) : '',
            'service' => substr($this->_service_type, 0, 50) ? substr($this->_service_type, 0, 50) : '',
            'customsDescription' => $customs_description ? substr($customs_description, 0, 50) : '',
            'internalAccountNumber' => '',
            'numberOfParcels' => '',
            'weightUnitOfMeasure' => '',
            'incoterms' => '',
            'airwayBillNumber' => '',
            'originalATA' => '',
            'customsEntryNumber' => '',
            'customerId' => substr($order->getCustomerId(), 0, 64) ? substr($order->getCustomerId(), 0, 64) : '',
            'products' => $order_items,
        ];
                $this->createLogs(json_encode($order_array));
                $zigzagId = $this->sendOrderDataToZigZag(json_encode($order_array), $order_id);

                return $zigzagId;
            } else {
                $this->createLogs('Zigzag not Enabled');
                $this->updateStatusNote('', $order, 'Zigzag not Enabled', '');

                return 'N/A';
            }
        } catch (\Exception $e) {
            $this->createLogs('Exception in creating order json  is '.$e->getMessage());
        }
    }

    public function updateStatusNote($orderJson, $order, $note, $response)
    {
        $error_string = '<br> ZigzagError: </br>';
        if ($orderJson != '') {
            foreach ($response->errors as $error) {
                if (strpos($error->key, 'Products[') !== false) {
                    $key_array = explode('Products[', $error->key);
                    $product_no = (int) $key_array[1][0];
                    $error_string = $error_string.'<br> For Product : ('.json_decode($orderJson)->products[$product_no]->productInformation[0]->itemTitle.').  error is : '.$error->messages[0].'</br>';
                } else {
                    $error_string = $error_string.'<br>'.$error->messages[0].'</br>';
                }
            }
        } else {
            $error_string = $error_string.'<br>'.$note.'</br>';
        }
        $order->addStatusHistoryComment($error_string);
        $order->save();
    }

    /**
     * Return zigzag order identifier
     * This function will send a curl request to zigzag portal
     * for put order request.
     *
     * @param array|  $orderJson
     * @param string| $orderId
     *
     * @return string
     */
    public function sendOrderDataToZigZag($orderJson, $orderId)
    {
        $headers = $this->getAccessToken();
        $curl = curl_init();
        $url = $this->_retailer_orders_url;
        $url = rtrim($url, '/ ');
        $url = $url.'/'.$orderId;
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'PUT',
            CURLOPT_POSTFIELDS => $orderJson,
        ]);

        $response = curl_exec($curl);
        $response = json_decode($response);
        $this->createLogs('order request url is '.$url);

        $this->createArrayLogs('For order Id: '.$orderId.' response is ', $response);
        $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
        $order = $objectManager->create('\Magento\Sales\Model\Order')->loadByIncrementId($orderId);

        if ($response != null) {
            if ($response->code == 2 || $response->code == 3) {
                $this->createLogs('For order Id: '.$orderId.' error key is '.$response->errors[0]->key);
                $this->createArrayLogs('For order Id: '.$orderId.' response error messages: ', $response->errors);
                $this->updateStatusNote($orderJson, $order, '', $response);
                $zigzagId = 'N/A';
            } else {
                $zigzagId = $response->data;
            }
            $this->createLogs('For order Id: '.$orderId.' response code is '.$response->code);
        } else {
            $this->updateStatusNote('', $order, 'Response not found from Zigzag. ', '');
            $zigzagId = 'N/A';
        }

        $err = curl_error($curl);
        $this->createArrayLogs('For order Id: '.$orderId.' curl error is ', $err);
        curl_close($curl);

        return $zigzagId;
    }

    /**
     *   Sends Previous or Missing orders to zigzag portal.
     *
     * @param string| from date for orders, $from
     * @param string| to date for orders,   $to
     */
    public function sendPreviousOrders($from = null, $to = null)
    {
        $this->createLogs('Send Previous Order ');

        if ($from == null || $to == null) {
            $fromDate = date('Y-m-d 00:00:00', strtotime('-'.$from.' days'));
            $toDate = date('Y-m-d 23:59:59', strtotime('now'));
        } else {
            $from = str_replace('/', '-', $from);
            $fromDate = date('Y-m-d 00:00:00', strtotime($from));
            $to = str_replace('/', '-', $to);
            $toDate = date('Y-m-d 23:59:59', strtotime($to));
        }
        /* Get the collection */
        $orders = $this->_orderModel->getCollection()
            ->addAttributeToFilter('created_at', ['from' => $fromDate, 'to' => $toDate])
            ->addAttributeToFilter('state', ['eq' => \Magento\Sales\Model\Order::STATE_COMPLETE]);
        $this->createLogs('from Date is '.$fromDate);
        $this->createLogs('to Date is '.$toDate);

        $this->createLogs('Total Orders count is '.count($orders));
        foreach ($orders as $order) {
            $state = $order->getState();
            if ($state == 'complete') {
                $this->createLogs('*********Logs started for orderId: '.$order->getIncrementId().'************');
                if ($order->getZigzagReturnKey() == null || $order->getZigzagReturnKey() == 'N/A') {
                    $zigzagId = $this->getOrderJson($order);
                    $order->setZigzagReturnKey($zigzagId);
                    $order->save();
                }
                $this->createLogs('*********Logs completed for orderId: '.$order->getIncrementId().'************');
            }
        }
    }

    /**
     * Return shipment tracking number
     * This function returns shipment tracking numbers.
     *
     * @param array|Mage_Sales_Model_Order $order
     *
     * @return array
     */
    public function getTrackingNumbers($order)
    {
        $tracking_numbers = [];
        foreach ($order->getTracksCollection() as $_track) {
            $tracking_numbers[] = $_track->getNumber();
        }
        $tracking_numbers = implode(',', $tracking_numbers);

        return $tracking_numbers;
    }

    public function getProductImage($product)
    {
        $media = $this->_storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
        $imageUrl = $media.'catalog/product/'.$product['image'];

        return $imageUrl;
    }

    /**
     * Return boolean flag
     *   checks whether zigzag extension is enable or disable.
     */
    public function checkEnable()
    {
        $this->createLogs($this->_enable);
        if ($this->_enable) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Return boolean flag
     * checks whether zigzag extension is in debug mode.
     */
    public function checkDebugMode()
    {
        if ($this->_debug) {
            return true;
        } else {
            return false;
        }
    }

    /**
     * Return boolean flag
     *   create logs file.
     */
    public function createLogs($message)
    {
        if ($this->checkDebugMode()) {
            $this->_logger->info($message);
        }
    }

    /**
     * Return boolean flag
     *   create logs file.
     */
    public function createArrayLogs($message, $array)
    {
        if ($this->checkDebugMode()) {
            $this->_logger->info($message, ['array: ', $array]);
        }
    }

    /**
     * Return string
     *   check product custom attribute exists or not, then return value of custom attribute.
     */
    public function getProductCustomAttributeValue($product, $attribute)
    {
        $attr = $product->getResource()->getAttribute($attribute);
        if ($attr) {
            $attr_value = $attr->getFrontend()->getValue($product);
        } else {
            $attr_value = '';
        }

        return $attr_value;
    }

    public function checkApiConnection($data)
    {
        $url = $data['token_url'];
        $data = [
            'Username' => $data['api_username'],
            'Password' => $data['api_password'],
        ];
        $data = json_encode($data);
        $handle = curl_init();
        $config = [
            'Cache-Control' => 'no-cache',
            'Content-Type' => 'application/json',
        ];
        $config = json_encode($config);
        curl_setopt_array($handle, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => $data,
            CURLOPT_HTTPHEADER => [
                'Cache-Control: no-cache',
                'Content-Type: application/json',
            ],
        ]);
        $curl_response = curl_exec($handle);
        $response_httpcode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);
        $auth_object = json_decode($curl_response);
        try {
            if ($auth_object != null && $auth_object->code == 1) {
                $tok = $auth_object->data;
            } else {
                $tok = '';
            }
        } catch (\Exception $e) {
            $this->createLogs('SERVER ISSUE');
        }
        if ($auth_object != null) {
            if ($response_httpcode == 200 && $auth_object->code == 1) {
                return 'success';
            } elseif ($response_httpcode == 200 && $auth_object->code == 2) {
                return $auth_object->errors[0]->messages[0];
            } elseif ($response_httpcode != 200) {
                $this->createLogs('*********Access token url not found, auth object NOT null  ************');
                $this->createLogs('*********Http Code is : '.$response_httpcode.'  ************');

                return 'Access token url not found';
            }
        } else {
            if ($response_httpcode != 200) {
                $this->createLogs('*********Access token url not found, auth object null  ************');
                $this->createLogs('*********Http Code is : '.$response_httpcode.'  ************');

                return 'Access token url not found';
            }
        }
    }
}
