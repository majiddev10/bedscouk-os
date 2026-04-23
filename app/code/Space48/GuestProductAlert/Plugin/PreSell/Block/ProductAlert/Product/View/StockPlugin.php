<?php declare(strict_types=1);

namespace Space48\GuestProductAlert\Plugin\PreSell\Block\ProductAlert\Product\View;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Space48\PreSell\Block\ProductAlert\Product\View\Stock as Subject;

class StockPlugin
{
    /** @var \Magento\Catalog\Helper\Data */
    private $productHelper;

    /** @var \Space48\GuestProductAlert\Helper\Product */
    private $alertHelper;

    public function __construct(
        \Magento\Catalog\Helper\Data $productHelper,
        \Space48\GuestProductAlert\Helper\Product $alertHelper
    ) {
        $this->productHelper = $productHelper;
        $this->alertHelper = $alertHelper;
    }

    /**
     * Check if stock alerts are allowed to show on the product level.
     *
     * @param Subject $subject
     * @param bool    $result
     *
     * @return bool
     */
    public function afterShowNotifyMeButton(Subject $subject, bool $result): bool
    {
        if ($result) {
            $product = $this->productHelper->getProduct();

            if ($product instanceof Product) {
                return $this->alertHelper->areAlertsEnabled($product);
            }
        }

        return $result;
    }
}
