<?php

declare(strict_types=1);

namespace Focus\DeliveryBlock\Block;

use Magento\Framework\View\Element\Template\Context;
use Magento\Framework\Registry;
use Magento\Framework\View\Element\Template;

/**
 * @CurrentProduct
 */
class CurrentProduct extends Template
{
    /**
     * @var Registry
     */
    private $registry;

    /**
     * @param Registry $registry
     */
    public function __construct(
        Registry $registry,
        Context  $context,
    )
    {
        $this->registry = $registry;
        parent::__construct($context);
    }

    /**
     * @return mixed|null
     */
    public function getCurrentProduct()
    {
        return $this->registry->registry('current_product');
    }
}
