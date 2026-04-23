<?php

declare(strict_types=1);

namespace Focus\CustomNewsLetter\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

/**
 * @NewsletterPopup
 */
class NewsletterPopup extends Template
{
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;


    /**
     * @param Template\Context $context
     * @param ScopeConfigInterface $scopeConfig
     * @param array $data
     */
    public function __construct(
        Template\Context     $context,
        ScopeConfigInterface $scopeConfig,
        array                $data = []
    )
    {
        $this->scopeConfig = $scopeConfig;
        parent::__construct($context, $data);
    }

    /**
     * @return mixed
     */
    public function isNewsletterEnabled()
    {
        return $this->scopeConfig->getValue(
            'newsconfig/general/enable',
            ScopeInterface::SCOPE_STORE
        );
    }

    /**
     * @return string
     */
    public function getFormActionUrl()
    {
        return $this->getUrl('newsletter/subscriber/new', ['_secure' => true]);
    }
}
