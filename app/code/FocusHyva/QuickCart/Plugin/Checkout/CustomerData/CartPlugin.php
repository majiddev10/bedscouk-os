<?php

declare(strict_types=1);

namespace FocusHyva\QuickCart\Plugin\Checkout\CustomerData;

use FocusHyva\QuickCart\Helper\Data as QuickCartHelper;
use Magento\Checkout\CustomerData\Cart;
use Psr\Log\LoggerInterface;

class CartPlugin
{
    public function __construct(
        private readonly QuickCartHelper $helper,
        private readonly LoggerInterface $logger,
    ) {}

    public function afterGetSectionData(Cart $subject, array $result): array
    {
        if (!$this->helper->isEnabled()) {
            return $result;
        }

        // Feature C: Grand total
        if ($this->helper->isGrandTotalEnabled()) {
            $grandTotal = $this->helper->getGrandTotal();
            if ($grandTotal !== false) {
                $result['grand_total_amount'] = $grandTotal;
            }
        }

        // Feature B: Coupon section data
        $couponEnabled = $this->helper->isCouponCodeEnabled();
        $result['quickcart_coupon_enabled'] = $couponEnabled;

        if ($couponEnabled) {
            $couponCode = $this->helper->getCouponCodeForQuote();
            $hasCoupon = strlen($couponCode) > 0;
            $result['coupon_code'] = $couponCode;
            $result['has_coupon'] = $hasCoupon;
            $result['discount_amount'] = $hasCoupon ? ($this->helper->getDiscountAmount() ?: false) : false;
        } else {
            $result['coupon_code'] = '';
            $result['has_coupon'] = false;
            $result['discount_amount'] = false;
        }

        return $result;
    }
}
