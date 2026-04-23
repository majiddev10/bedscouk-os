<?php

namespace CoxAndCox\BusinessMessaging\Block;

use Magento\Framework\View\Element\Template;

class Message extends Template
{
    public function getMessage()
    {
        if ($this->isEnabled()) {
            return $this->getConfig('message/message_content');
        }
    }

    public function isEnabled()
    {
        return $this->getConfig('general/enabled');
    }

    private function getConfig($node)
    {
        return $this->_scopeConfig->getValue('businessmessaging/' . $node);
    }
}
