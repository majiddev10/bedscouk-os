<?php
declare(strict_types=1);

namespace Focus\OrderSubmitKSystem\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * @class Config
 */
class Config
{
    /**
     * Const K System Fields
     */
    const CONFIG_PATH_K_System_ENABLED = 'custom_shipment_email_template/order_export/enabled';
    const CONFIG_PATH_K_System_API_TOKEN = 'custom_shipment_email_template/order_export/api_token';
    const CONFIG_PATH_K_System_API_URL = 'custom_shipment_email_template/order_export/api_url';
    const CONFIG_PATH_K_System_COMPANY = 'custom_shipment_email_template/order_export/company';


    /**
     * @var ScopeConfigInterface
     */
    private ScopeConfigInterface $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @return bool
     */
    final public function isModuleEnabled(): bool
    {
        return (bool)$this->getDefaultConfig(self::CONFIG_PATH_K_System_ENABLED);
    }

    /**
     * @param string|null $path
     * @return bool
     */
    final public function getDefaultConfig(?string $path): bool
    {
        return (bool)$this->scopeConfig->getValue($path, ScopeConfigInterface::SCOPE_TYPE_DEFAULT);
    }

    /**
     * @param string $scopeType
     * @param string|null $scopeCode
     * @return string
     */
    final public function kSystemGetApiUrl(string $scopeType = ScopeInterface::SCOPE_STORE, ?string $scopeCode = null): string
    {
        $value = $this->scopeConfig->getValue(self::CONFIG_PATH_K_System_API_URL, $scopeType, $scopeCode);
        return ($value !== null) ? (string)$value : '';
    }

    /**
     * @param string $scopeType
     * @param string|null $scopeCode
     * @return string
     */
    final public function kSystemGetApiToken(string $scopeType = ScopeInterface::SCOPE_STORE, ?string $scopeCode = null): string
    {
        $value = $this->scopeConfig->getValue(self::CONFIG_PATH_K_System_API_TOKEN, $scopeType, $scopeCode);
        return ($value !== null) ? (string)$value : '';
    }

    /**
     * Get Company name from the configuration
     *
     * @param string $scopeType
     * @param string|null $scopeCode
     * @return string
     */
    final public function kSystemGetCompany(string $scopeType = ScopeInterface::SCOPE_STORE, ?string $scopeCode = null): string
    {
        $value = $this->scopeConfig->getValue(self::CONFIG_PATH_K_System_COMPANY, $scopeType, $scopeCode);
        return ($value !== null) ? (string)$value : '';
    }
}
