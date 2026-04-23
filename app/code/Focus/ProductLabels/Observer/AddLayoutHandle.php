<?php

namespace Focus\ProductLabels\Observer;

use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Registry;
use Focus\ProductLabels\Helper\Data as LabelsHelper;

class AddLayoutHandle implements ObserverInterface
{
    protected $registry;
    protected $labelsHelper;

    public function __construct(
        Registry $registry,
        LabelsHelper $labelsHelper
    ) {
        $this->registry     = $registry;
        $this->labelsHelper = $labelsHelper;
    }

    public function execute(Observer $observer)
    {
        if (!$this->labelsHelper->isEnabled()) {
            return;
        }

        $configAttributeSetIds = $this->labelsHelper->getAttributeSetIds();
        if (empty($configAttributeSetIds)) {
            return;
        }

        $product = $this->registry->registry('current_product');
        if (!$product || !$product->getId()) {
            return;
        }

        if (in_array((int)$product->getAttributeSetId(), array_map('intval', $configAttributeSetIds), true)) {
            $layout = $observer->getEvent()->getLayout();
            $layout->getUpdate()->addHandle('focus_productlabels_active');
        }
    }
}