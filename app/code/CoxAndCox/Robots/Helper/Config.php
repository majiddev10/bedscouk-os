<?php

namespace CoxAndCox\Robots\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Store\Model\ScopeInterface;

class Config extends AbstractHelper
{
    public const XML_PATH_ENABLED = 'cox_and_cox_robots/general/is_robots_enabled';
    public const XML_PATH_ROBOTS_NOINDEX_URLS = 'cox_and_cox_robots/general/robots_noindex_urls';

    /**
     * Is extension enabled
     *
     * @return bool
     */
    public function isEnabled(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_ENABLED, ScopeInterface::SCOPE_STORE);
    }

    /**
     * Get 'NOINDEX' URLs or part of URLs array
     *
     * @return array
     */
    public function getRobotsNoindexUrls(): array
    {
        $pages = $this->scopeConfig->getValue(self::XML_PATH_ROBOTS_NOINDEX_URLS, ScopeInterface::SCOPE_STORE);
        $pages = explode("\n", trim($pages));

        return array_map('trim', $pages);
    }
}
