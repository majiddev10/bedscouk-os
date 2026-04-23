<?php declare(strict_types=1);

namespace Space48\GuestProductAlert\Helper;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Framework\DataObject;

class Product
{
    const ATTR_ENABLE_ALERTS = 'enable_alerts';

    /**
     * Check if product alerts are enabled on the product level.
     *
     * @param ProductInterface $product
     *
     * @return bool
     */
    public function areAlertsEnabled(ProductInterface $product): bool
    {
        if ($product instanceof DataObject) {
            $enableAlerts = $product->getData(self::ATTR_ENABLE_ALERTS);

            return $enableAlerts === null
                || $enableAlerts === ''
                || (int)$enableAlerts === Boolean::VALUE_YES;
        }

        return true;
    }
}

