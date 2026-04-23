<?php

declare(strict_types=1);

namespace Focus\CheckoutAddressField\Plugin\Block\Checkout;

/**
 * @AttributeMerger
 */
class AttributeMerger
{

    /**
     * @param \Magento\Checkout\Block\Checkout\AttributeMerger $subject
     * @param $result
     * @return array
     */
    public function afterMerge(\Magento\Checkout\Block\Checkout\AttributeMerger $subject, $result)
    {
        $result['street']['children'][0]['placeholder'] = __('Search your address...');

        return $result;
    }
}
