<?php
/**
 * Space48_DeliveryReturns
 *
 * @category    Space48
 * @package     Space48_DeliveryReturns
 * @Date        04/2017
 * @license     http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @author      @diazwatson
 */

namespace Space48\DeliveryReturns\Block\Catalog\Product\View;

use Magento\Catalog\Model\Product;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Space48\DeliveryReturns\Model\Product\Attribute\Source\ManDelivery;

class Delivery extends Template
{

    /**
     * @var Product
     */
    private $product;

    /**
     * Core registry
     *
     * @var Registry
     */
    private $coreRegistry;

    /**
     * Block Constructor
     * @param Context  $context
     * @param Registry $registry
     * @param array    $data
     */
    public function __construct(
        Context $context,
        Registry $registry,
        array $data = []
    ) {
        $this->coreRegistry = $registry;
        parent::__construct($context, $data);
    }

    /**
     * Product
     *
     * @return Product
     */
    public function getProduct()
    {
        if (!$this->product) {
            $this->product = $this->coreRegistry->registry('product');
        }

        return $this->product;
    }

    /**
     * Return if product is one-man delivery
     *
     * @return boolean
     */
    public function isOneManDelivery()
    {
        return $this->getManDelivery() === ManDelivery::ONE_MAN;
    }

    /**
     * Return if product is two-man delivery
     *
     * @return boolean
     */
    public function isTwoManDelivery()
    {
        return $this->getManDelivery() === ManDelivery::TWO_MAN;
    }

    /**
     * Return if product is one-man delivery
     *
     * @return boolean
     */
    public function isOneManDeliveryPlus()
    {
        return $this->getManDelivery() === ManDelivery::ONE_MAN_PLUS;
    }

    /**
     * Return if product is two-man delivery
     *
     * @return boolean
     */
    public function isTwoManDeliveryPlus()
    {
        return $this->getManDelivery() === ManDelivery::TWO_MAN_PLUS;
    }

    /**
     * @return int
     */
    private function getManDelivery()
    {
        return (int)$this->getProduct()->getData('man_delivery');
    }
}
