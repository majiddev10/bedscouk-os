<?php

declare(strict_types=1);

namespace FocusHyva\PdpMattressDesign\Plugin;

use Focus\PdpMattressDesign\Observer\AddLayoutHandleObserver;
use Hyva\Theme\Service\CurrentTheme;
use Magento\Framework\Event\Observer;

/**
 * After plugin on Focus_PdpMattressDesign's layout handle observer.
 *
 * The original observer adds 'catalog_product_view_mattress_layout' on layout_load_before.
 * Hyva's AddLayoutHandles observer also fires on layout_load_before and adds hyva_ prefixes,
 * but may run before the Focus observer — meaning hyva_catalog_product_view_mattress_layout
 * never gets added automatically.
 *
 * This plugin runs immediately after the Focus observer and explicitly adds the hyva_ handle
 * when the Hyva theme is active, ensuring our hyva_catalog_product_view_mattress_layout.xml
 * layout file is loaded.
 */
class AddHyvaLayoutHandle
{
    private CurrentTheme $currentTheme;

    public function __construct(CurrentTheme $currentTheme)
    {
        $this->currentTheme = $currentTheme;
    }

    public function afterExecute(AddLayoutHandleObserver $subject, $result, Observer $observer): void
    {
        if (!$this->currentTheme->isHyva()) {
            return;
        }

        $layout = $observer->getEvent()->getLayout();
        $handles = $layout->getUpdate()->getHandles();

        if (in_array('catalog_product_view_mattress_layout', $handles, true)
            && !in_array('hyva_catalog_product_view_mattress_layout', $handles, true)
        ) {
            $layout->getUpdate()->addHandle('hyva_catalog_product_view_mattress_layout');
        }
    }
}
