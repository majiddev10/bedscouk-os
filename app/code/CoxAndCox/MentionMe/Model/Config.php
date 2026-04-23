<?php

namespace CoxAndCox\MentionMe\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;

class Config
{
    private $scopeConfig;

    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    public function isDemoMode()
    {
        return $this->scopeConfig->getValue('mentionme/general/demo_mode');
    }

    public function isEnabled()
    {
        return $this->scopeConfig->getValue('mentionme/general/enabled');
    }

    public function getDemoDomain()
    {
        return $this->scopeConfig->getValue('mentionme/general/demo_domain');
    }

    public function getLiveDomain()
    {
        return $this->scopeConfig->getValue('mentionme/general/live_domain');
    }

    public function getReferrerPath()
    {
        return $this->scopeConfig->getValue('mentionme/referrer_integration/referrer_path');
    }

    public function getRefereePath()
    {
        return $this->scopeConfig->getValue('mentionme/referee_integration/referee_path');
    }

    public function getReferrerImplementationMethod()
    {
        return $this->scopeConfig->getValue('mentionme/referrer_integration/referrer_implementation_method');
    }

    public function getRefereeImplementationMethod()
    {
        return $this->scopeConfig->getValue('mentionme/referee_integration/referee_implementation_method');
    }

    public function getPartnerCode()
    {
        return $this->scopeConfig->getValue('mentionme/general/partner_code');
    }
}
