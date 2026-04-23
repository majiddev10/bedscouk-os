<?php

namespace CoxAndCox\Analytics\Plugin\Block;

class ListJson
{
    /** @var \Magento\Checkout\Model\Session */
    private $checkoutSession;

    /** @var \Magento\Framework\Serialize\Serializer\Json */
    private $json;

    public function __construct(
        \Magento\Checkout\Model\Session $checkoutSession,
        \Magento\Framework\Serialize\Serializer\Json $json
    ) {
        $this->checkoutSession = $checkoutSession;
        $this->json = $json;
    }

    public function aroundGetCartContent(\Magento\GoogleTagManager\Block\ListJson $subject, callable $proceed)
    {
        $cart = [];

        $quote = $this->getCheckoutSession()->getQuote();

        foreach ($quote->getAllVisibleItems() as $item) {
            $cart[] = $this->formatProduct($item);
        }

        return $this->json->serialize($cart);
    }

    public function aroundGetCartContentForUpdate(\Magento\GoogleTagManager\Block\ListJson $subject, callable $proceed)
    {
        $cart = [];

        $quote = $this->getCheckoutSession()->getQuote();

        foreach ($quote->getAllVisibleItems() as $item) {
            $cart[$item->getSku()] = $this->formatProduct($item);
        }

        return $this->json->serialize($cart);
    }

    private function formatProduct(\Magento\Quote\Model\Quote\Item $item): array
    {
        return [
            'id'    => $item->getSku(),
            'name'  => $item->getName(),
            'price' => $item->getPriceInclTax(),
            'qty'   => $item->getQty(),
        ];
    }

    private function getCheckoutSession(): \Magento\Checkout\Model\Session
    {
        if (!$this->checkoutSession->isSessionExists()) {
            $this->checkoutSession->start();
        }

        return $this->checkoutSession;
    }
}
