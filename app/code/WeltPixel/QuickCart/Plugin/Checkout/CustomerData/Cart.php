<?php

namespace WeltPixel\QuickCart\Plugin\Checkout\CustomerData;

use Magento\Framework\UrlInterface;
use WeltPixel\QuickCart\Helper\Data as QuickCartHelper;
use Magento\Framework\View\LayoutInterface;
use Magento\Quote\Model\Cart\CartTotalRepository;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Checkout\Helper\Data as CheckoutHelper;
class Cart
{
    /**
     * @var QuickCartHelper
     */
    protected $quickCartHelper;

    /**
     * @var LayoutInterface
     */
    protected $layout;

    /**
     * Url Builder
     *
     * @var UrlInterface
     */
    protected $urlBuilder;

    /**
     * @var CartTotalRepository
     */
    protected $cartTotalRepository;

    private CheckoutSession $checkoutSession;

    private CheckoutHelper $checkoutHelper;



    /**
     * @param QuickCartHelper $quickCartHelper
     * @param LayoutInterface $layout
     * @param UrlInterface $urlBuilder
     * @param CartTotalRepository $cartTotalRepository
     */
    public function __construct(
        QuickCartHelper $quickCartHelper,
        LayoutInterface $layout,
        UrlInterface $urlBuilder,
        CartTotalRepository $cartTotalRepository,
        CheckoutSession $checkoutSession,
        CheckoutHelper $checkoutHelper,

    ) {
        $this->quickCartHelper = $quickCartHelper;
        $this->layout = $layout;
        $this->urlBuilder = $urlBuilder;
        $this->cartTotalRepository = $cartTotalRepository;
        $this->checkoutSession = $checkoutSession;
        $this->checkoutHelper = $checkoutHelper;
    }

    /**
     * @param \Magento\Checkout\CustomerData\Cart $subject
     * @param array $result
     * @return array
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function afterGetSectionData(\Magento\Checkout\CustomerData\Cart $subject, $result)
    {
        if (!$this->quickCartHelper->quicartIsEnabled()) {
            return $result;
        }

        $isCouponCodeDisplayEnabled = false;
        $hasCouponCode = false;
        $discountAmount = false;
        $couponCode = $this->quickCartHelper->getCouponCodeForQuote();
        if ($this->quickCartHelper->isCouponCodeEnabled()) {
            $isCouponCodeDisplayEnabled = true;
            $hasCouponCode = (bool) strlen($couponCode);
            if ($hasCouponCode) {
                $discountAmount = $this->quickCartHelper->getDiscountAmount($this->cartTotalRepository);
            }
        }
        $totals = $this->getQuote()->getTotals();
        $data['grandTotalAmount'] = $totals['grand_total']?->getData('value');
        if($data['grandTotalAmount'])
        {
            $result['grand_total_amount'] = $this->checkoutHelper->formatPrice($data['grandTotalAmount']);
        }
        $result['weltpixel_quickcart_coupon_enabled'] = $isCouponCodeDisplayEnabled;
        $result['weltpixel_quickcart_has_coupon_code'] = $hasCouponCode;
        $result['weltpixel_quickcart_coupon_code'] = $couponCode;
        $result['weltpixel_quickcart_discount_amount'] = $discountAmount;

        $result['weltpixel_quickcart_coupon_url'] = $this->urlBuilder->getUrl('customcart/cart/coupon');
        return $result;
    }


    /**
     * @return \Magento\Quote\Api\Data\CartInterface|\Magento\Quote\Model\Quote|null
     */
    private function getQuote(): \Magento\Quote\Api\Data\CartInterface|\Magento\Quote\Model\Quote|null
    {$quote = null;
        try {
                $quote = $this->checkoutSession->getQuote();
        }
        catch (\Exception $e) {
            echo 'error' .$e->getMessage();
        }
        return $quote;
    }
}
