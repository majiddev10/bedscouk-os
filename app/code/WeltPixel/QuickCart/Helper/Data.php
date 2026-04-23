<?php

namespace WeltPixel\QuickCart\Helper;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Pricing\Helper\Data as PriceHelper;
use Magento\Quote\Model\Cart\CartTotalRepository;
use Magento\SalesRule\Model\ResourceModel\Rule\CollectionFactory as SalesRuleCollectionFactory;
use Magento\Store\Model\ScopeInterface;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Quote\Api\Data\CartInterface;

/**
 * @SuppressWarnings(PHPMD.TooManyFields)
 * @SuppressWarnings(PHPMD.CouplingBetweenObjects)
 */
class Data extends \Magento\Framework\App\Helper\AbstractHelper
{
    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var CheckoutSession
     */
    protected $checkoutSession;

    /**
     * @var PriceHelper
     */
    protected $priceHelper;

    /**
     * @var array
     */
    protected $_quickcartOptions;

    /**
     * @var SalesRuleCollectionFactory
     */
    protected $salesRuleCollectionFactory;

    /**
     * @var \Magento\Tax\Model\Config
     */
    protected $taxConfig;

    /**
     * @var \Magento\Checkout\Helper\Data
     */
    protected $checkoutHelper;

    private CartRepositoryInterface $quoteRepository;

    private CartInterface $cartInterface;

    protected  $freeShippingOptions = [
        [
            'flag' => 'carriers/freeshipping/active',
            'flag_free_shipping' => 'carriers/freeshipping/active',
            'treshold' => 'carriers/freeshipping/free_shipping_subtotal'
        ],
        [
            'flag' => 'carriers/ups/active',
            'flag_free_shipping' => 'carriers/ups/free_shipping_enable',
            'treshold' => 'carriers/ups/free_shipping_subtotal'
        ],
        [
            'flag' => 'carriers/usps/active',
            'flag_free_shipping' => 'carriers/usps/free_shipping_enable',
            'treshold' => 'carriers/usps/free_shipping_subtotal'
        ],
        [
            'flag' => 'carriers/fedex/active',
            'flag_free_shipping' => 'carriers/fedex/free_shipping_enable',
            'treshold' => 'carriers/fedex/free_shipping_subtotal'
        ],
        [
            'flag' => 'carriers/dhl/active',
            'flag_free_shipping' => 'carriers/dhl/free_shipping_enable',
            'treshold' => 'carriers/dhl/free_shipping_subtotal'
        ]
    ];


    /**
     * Data constructor.
     * @param \Magento\Framework\App\Helper\Context $context
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     * @param CheckoutSession $checkoutSession
     * @param PriceHelper $priceHelper
     * @param SalesRuleCollectionFactory $salesRuleCollectionFactory
     * @param \Magento\Tax\Model\Config $taxConfig
     * @param \Magento\Checkout\Helper\Data $checkoutHelper
     */
    public function __construct(
        \Magento\Framework\App\Helper\Context $context,
        \Magento\Store\Model\StoreManagerInterface $storeManager,
        CheckoutSession $checkoutSession,
        PriceHelper $priceHelper,
        SalesRuleCollectionFactory $salesRuleCollectionFactory,
        \Magento\Tax\Model\Config $taxConfig,
        \Magento\Checkout\Helper\Data $checkoutHelper,
        CartRepositoryInterface $quoteRepository
    ) {
        parent::__construct($context);

        $this->_storeManager = $storeManager;
        $this->checkoutSession = $checkoutSession;
        $this->priceHelper = $priceHelper;
        $this->salesRuleCollectionFactory = $salesRuleCollectionFactory;
        $this->taxConfig = $taxConfig;
        $this->checkoutHelper = $checkoutHelper;
        $this->quoteRepository = $quoteRepository;
        $this->_quickcartOptions = $this->scopeConfig->getValue('weltpixel_quick_cart', ScopeInterface::SCOPE_STORE);
    }

    /**
     * Check if QuickCart is enabled
     *
     * @return mixed
     */
    public function quicartIsEnabled()
    {
        return $this->scopeConfig->getValue(
            'weltpixel_quick_cart/general/enable',
            ScopeInterface::SCOPE_STORE,
            $this->getStoreId()
        );
    }

    /**
     * Check if should open mini-cart after an item was added
     *
     * @return mixed
     */
    public function openMinicart()
    {
        if ($this->quicartIsEnabled()) {
            return $this->scopeConfig->getValue(
                'weltpixel_quick_cart/general/open_minicart',
                ScopeInterface::SCOPE_STORE,
                $this->getStoreId()
            );
        }

        return false;
    }

    /**
     * @return int
     */
    public function getStoreId()
    {
        return $this->_storeManager->getStore()->getId();
    }


    public function getQtyTemplateForQuickCartCart() {
        return  'WeltPixel_QuickCart/minicart/item/default_plus_minus';

    }


    /**
     * @param int $storeId
     * @return bool
     */
    public function isCouponCodeEnabled($storeId = null)
    {
        return $this->scopeConfig->getValue('weltpixel_quick_cart/shopping_cart_content/enable_coupon_codes', ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @param int $storeId
     * @return string
     */
    public function getQuickCartDisplayOptions($storeId = null)
    {
        return $this->scopeConfig->getValue('weltpixel_quick_cart/general/open_minicart_display_options', ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @param int|null $storeId
     * @return int
     */
    public function getMobileBreakPoint($storeId = null)
    {
        $wpMobileBreakpoint = str_replace("px", "", $this->scopeConfig->getValue('weltpixel_frontend_options/breakpoints/screen__m', ScopeInterface::SCOPE_STORE, $storeId) ?? '');
        if (isset($wpMobileBreakpoint) && strlen($wpMobileBreakpoint)) {
            return $wpMobileBreakpoint;
        }

        return 768;
    }

    /**
     * @param int $storeId
     * @return bool
     */
    public function isQuickCartDiscountedPriceEnabled($storeId = null)
    {
        return $this->scopeConfig->getValue('weltpixel_quick_cart/shopping_cart_content/discount_display_mode_enable', ScopeInterface::SCOPE_STORE, $storeId);
    }

    /**
     * @return string
     * @throws \Magento\Framework\Exception\LocalizedException
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getCouponCodeForQuote()
    {
        //$quote = $this->quoteRepository->getActive($cartId);
        return $this->checkoutSession->getQuote()->getCouponCode() ?? '';
    }

    /**
     * @param CartTotalRepository $cartTotalRepository
     * @return float|null|false
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getDiscountAmount($cartTotalRepository)
    {
        $totals = $cartTotalRepository->get($this->checkoutSession->getQuote()->getId());
        $discountAmount = $totals->getDiscountAmount();
        if ($discountAmount == 0.0) {
            return false;
        }
        return $this->checkoutHelper->formatPrice($discountAmount);
    }

}
