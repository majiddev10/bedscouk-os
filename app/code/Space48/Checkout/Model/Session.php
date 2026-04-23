<?php

namespace Space48\Checkout\Model;

use Magento\Checkout\Model\Session as CoreSession;

class Session extends CoreSession
{
    /**
     * Destroy/end a session
     * Unset all data associated with object
     *
     * @return $this
     */
    public function clearQuote()
    {
        $this->_eventManager->dispatch('checkout_quote_destroy', ['quote' => $this->getQuote()]);
        $this->_quote = null;
        $this->setQuoteId(null);
        $this->setLastSuccessQuoteId(null);
        $this->setLoadInactive(false);
        $this->replaceQuote($this->getQuote()->save());

        return $this;
    }
}
