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

namespace Space48\DeliveryReturns\Model\Product\Attribute\Source;

use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class ManDelivery extends AbstractSource
{
    const TWO_MAN_PLUS = 4;

    const ONE_MAN_PLUS = 3;

    const TWO_MAN = 2;

    const ONE_MAN = 1;

    /**
     * {@inheritdoc}
     */
    public function getOptionText($value)
    {
        foreach ($this->getAllOptions() as $option) {
            if ($option['value'] === $value) {
                return $option['label'];
            }
        }

        return false;
    }

    /**
     * {@inheritdoc}
     */
    public function getAllOptions()
    {
        if (null === $this->_options) {
            $this->_options = [
                ['label' => __('None'), 'value' => 0],
                ['label' => __('1 Man'), 'value' => self::ONE_MAN],
                ['label' => __('Two Man'), 'value' => self::TWO_MAN],
                ['label' => __('1 Man +'), 'value' => self::ONE_MAN_PLUS],
                ['label' => __('Two Man +'), 'value' => self::TWO_MAN_PLUS],
            ];
        }
        return $this->_options;
    }
}
