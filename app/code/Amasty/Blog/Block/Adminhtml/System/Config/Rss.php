<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Block\Adminhtml\System\Config;

use Amasty\Base\Block\Adminhtml\System\Config\Form\Field\Promo\PromoField;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Store\Model\ScopeInterface;

class Rss extends PromoField
{
    public const MAG_RSS_STATUS = 'rss/config/active';

    /**
     * @param AbstractElement $element
     * @return string
     */
    protected function _getElementHtml(AbstractElement $element)
    {
        $element->setDisabled(false);
        if (!$this->_scopeConfig->getValue(self::MAG_RSS_STATUS, ScopeInterface::SCOPE_STORE)) {
            $element->setDisabled(true);
            $element->setValue(0);
        }

        return parent::_getElementHtml($element);
    }
}
