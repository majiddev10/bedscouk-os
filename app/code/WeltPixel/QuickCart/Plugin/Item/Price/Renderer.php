<?php

namespace WeltPixel\QuickCart\Plugin\Item\Price;

use WeltPixel\QuickCart\Helper\Data as QuickCartHelper;
use WeltPixel\QuickCart\ViewModel\Price as PriceViewModel;

class Renderer
{
    /**
     * @var QuickCartHelper
     */
    protected $quickCartHelper;
    protected $priceViewModel;

    /**
     * @param QuickCartHelper $quickCartHelper
     * @param FinalPriceBox   $finalPriceBox
     */
    public function __construct(
        QuickCartHelper $quickCartHelper,
        PriceViewModel $priceViewModel,
    ) {
        $this->quickCartHelper = $quickCartHelper;
        $this->priceViewModel = $priceViewModel;
    }

    /**
     * @param \Magento\Checkout\CustomerData\Cart $subject
     * @param string $template
     * @return array
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function beforeSetTemplate(\Magento\Weee\Block\Item\Price\Renderer $subject, $template)
    {
        if ($this->quickCartHelper->isQuickCartDiscountedPriceEnabled() && (strpos($template, 'sidebar.phtml')  !== false)) {
            $template = 'WeltPixel_QuickCart::checkout/cart/item/price/sidebar.phtml';
        }

        $subject->setData('view_model', $this->priceViewModel);
        return [$template];
    }
}
