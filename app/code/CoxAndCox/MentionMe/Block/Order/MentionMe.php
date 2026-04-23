<?php

namespace CoxAndCox\MentionMe\Block\Order;

use CoxAndCox\MentionMe\Model\Config;
use Magento\Checkout\Model\Session;
use Magento\Framework\Locale\Resolver;
use Magento\Framework\View\Element\Template;
use Magento\Sales\Model\Order;

class MentionMe extends Template
{
    /** @var \Magento\Sales\Model\Order */
    private $order;
    private $checkoutSession;
    private $referrerSituation = 'postpurchase';
    private $refereeSituation = 'checkout';
    private $mentionMeConfig;
    private $localeResolver;

    public function __construct(
        Config $mentionMeConfig,
        Resolver $localeResolver,
        Session $checkoutSession,
        Template\Context $context,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->checkoutSession = $checkoutSession;
        $this->setOrder();
        $this->mentionMeConfig = $mentionMeConfig;
        $this->localeResolver = $localeResolver;
    }

    /**
     * @return string
     * @throws \Exception
     */

    public function isEnabled()
    {
        return $this->getConfig('general/enabled');
    }

    public function getMentionMeReferrerUrl()
    {
        if ($this->mentionMeConfig->isEnabled() && $this->order instanceof Order) {
            return $this->mentionMeConfig->isDemoMode() ? $this->getDemoReferrerUrl() : $this->getLiveReferrerUrl();
        }
    }

    public function getMentionMeRefereeUrl()
    {
        if ($this->mentionMeConfig->isEnabled() && $this->order instanceof Order) {
            return $this->mentionMeConfig->isDemoMode() ? $this->getDemoRefereeUrl() : $this->getLiveRefereeUrl();
        }
    }

    private function getConfig($node)
    {
        return $this->_scopeConfig->getValue('mentionme/' . $node);
    }

    private function getLiveReferrerUrl()
    {
        return 'https://' . $this->mentionMeConfig->getLiveDomain() . '/'
            . $this->mentionMeConfig->getReferrerPath() . '/' . $this->getReferrerUrlPathParameters();
    }

    private function getDemoReferrerUrl()
    {
        return 'https://' . $this->mentionMeConfig->getDemoDomain() . '/'
            . $this->mentionMeConfig->getReferrerPath() . '/' . $this->getReferrerUrlPathParameters();
    }

    private function getReferrerUrlPathParameters()
    {
        return $this->getReferrerBasePath() . $this->getReferrerParameters();
    }

    private function getReferrerBasePath()
    {
        return $this->mentionMeConfig->getPartnerCode()
            . '?implementation=' . $this->mentionMeConfig->getReferrerImplementationMethod();
    }

    private function getReferrerParameters()
    {
        return '&email=' . $this->order->getCustomerEmail()
            . '&order_number=' . $this->order->getIncrementId()
            . '&firstname=' . $this->order->getBillingAddress()->getFirstname()
            . '&surname=' . $this->order->getBillingAddress()->getLastname()
            . '&order_total=' . $this->order->getSubtotal()
            . '&order_currency=' . $this->order->getOrderCurrencyCode()
            . '&situation=' . $this->referrerSituation
            . '&locale=' . $this->localeResolver->getLocale();
    }

    private function getDemoRefereeUrl()
    {
        return 'https://' . $this->mentionMeConfig->getDemoDomain() . '/'
            . $this->mentionMeConfig->getRefereePath() . '/' . $this->getRefereeUrlPathParameters();
    }

    private function getLiveRefereeUrl()
    {
        return 'https://' . $this->mentionMeConfig->getLiveDomain() . '/'
            . $this->mentionMeConfig->getRefereePath() . '/' . $this->getRefereeUrlPathParameters();
    }

    private function getRefereeUrlPathParameters()
    {
        return $this->getRefereeBasePath() . $this->getRefereeParameters();
    }

    private function getRefereeBasePath()
    {
        return $this->mentionMeConfig->getPartnerCode()
            . '?implementation=' . $this->mentionMeConfig->getRefereeImplementationMethod();
    }

    private function getRefereeParameters()
    {
        return '&situation=' . $this->refereeSituation
            . '&locale=' . $this->localeResolver->getLocale();
    }

    private function setOrder()
    {
        if ($this->checkoutSession && $this->checkoutSession->getLastRealOrder() instanceof Order) {
            $this->order = $this->checkoutSession->getLastRealOrder();
        }
    }
}
