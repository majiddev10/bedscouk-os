<?php declare(strict_types=1);

namespace Space48\GuestProductAlert\Plugin\ProductAlert\Model;

use Magento\Catalog\Api\Data\ProductInterface;
use Magento\ProductAlert\Model\ProductSalability;
use Magento\Store\Api\Data\WebsiteInterface;

class ProductSalabilityPlugin
{
    /** @var \Space48\GuestProductAlert\Helper\Product */
    private $helper;

    public function __construct(\Space48\GuestProductAlert\Helper\Product $helper)
    {
        $this->helper = $helper;
    }

    /**
     * Allow turning product alerts off on the product level.
     *
     * @param ProductSalability $subject
     * @param bool              $result
     * @param ProductInterface  $product
     * @param WebsiteInterface  $website
     *
     * @return bool
     */
    public function afterIsSalable(
        ProductSalability $subject,
        bool $result,
        ProductInterface $product,
        WebsiteInterface $website
    ) {
        return $result && $this->helper->areAlertsEnabled($product);
    }
}
