<?php

declare(strict_types=1);

namespace FocusHyva\QuickCart\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Pricing\PriceCurrencyInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Quote\Model\Cart\CartTotalRepository;

class Data extends AbstractHelper
{
    private const XML_PATH_ENABLE = 'focushyva_quickcart/general/enable';
    private const XML_PATH_COUPON = 'focushyva_quickcart/shopping_cart_content/enable_coupon_codes';
    private const XML_PATH_DISCOUNTED_PRICE = 'focushyva_quickcart/shopping_cart_content/enable_discounted_price';
    private const XML_PATH_CATEGORY_NAME = 'focushyva_quickcart/shopping_cart_content/enable_category_name';
    private const XML_PATH_GRAND_TOTAL = 'focushyva_quickcart/shopping_cart_content/enable_grand_total';

    public function __construct(
        Context $context,
        private readonly StoreManagerInterface $storeManager,
        private readonly CheckoutSession $checkoutSession,
        private readonly PriceCurrencyInterface $priceCurrency,
        private readonly CartTotalRepository $cartTotalRepository,
    ) {
        parent::__construct($context);
    }

    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLE,
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isCouponCodeEnabled(): bool
    {
        return $this->isEnabled() && $this->scopeConfig->isSetFlag(
            self::XML_PATH_COUPON,
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isDiscountedPriceEnabled(): bool
    {
        return $this->isEnabled() && $this->scopeConfig->isSetFlag(
            self::XML_PATH_DISCOUNTED_PRICE,
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isCategoryNameEnabled(): bool
    {
        return $this->isEnabled() && $this->scopeConfig->isSetFlag(
            self::XML_PATH_CATEGORY_NAME,
            ScopeInterface::SCOPE_STORE
        );
    }

    public function isGrandTotalEnabled(): bool
    {
        return $this->isEnabled() && $this->scopeConfig->isSetFlag(
            self::XML_PATH_GRAND_TOTAL,
            ScopeInterface::SCOPE_STORE
        );
    }

    public function getCouponCodeForQuote(): string
    {
        try {
            $quote = $this->checkoutSession->getQuote();
            return (string) ($quote->getCouponCode() ?? '');
        } catch (\Exception $e) {
            return '';
        }
    }

    public function getDiscountAmount(): string|false
    {
        try {
            $quote = $this->checkoutSession->getQuote();
            if (!$quote || !$quote->getId()) {
                return false;
            }
            $totals = $this->cartTotalRepository->get($quote->getId());
            $discount = $totals->getDiscountAmount();
            if (!$discount) {
                return false;
            }
            return $this->priceCurrency->format(abs((float) $discount), false);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getGrandTotal(): string|false
    {
        try {
            $quote = $this->checkoutSession->getQuote();
            if (!$quote || !$quote->getId()) {
                return false;
            }
            $totals = $quote->getTotals();
            $grandTotal = $totals['grand_total'] ?? null;
            if (!$grandTotal) {
                return false;
            }
            $value = $grandTotal->getData('value');
            if ($value === null) {
                return false;
            }
            return $this->priceCurrency->format((float) $value, false);
        } catch (\Exception $e) {
            return false;
        }
    }
}
