<?php
/**
 * Space48_CoreBug8094
 *
 * @category    Space48
 * @package     Space48_CoreBug8094
 * @Date        06/2017
 * @license     http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @author      @diazwatson
 */

namespace Space48\CoreBug8094\Plugin;

use Magento\Email\Model\Template as magentoModelTemplate;

class Template
{

    /**
     * @param magentoModelTemplate $subject
     * @param                      $result
     *
     * @return string
     */
    // @codingStandardsIgnoreStart
    public function afterGetSubject(magentoModelTemplate $subject, $result)
    // @codingStandardsIgnoreEnd
    {
        return htmlspecialchars_decode((string) $result, ENT_QUOTES);
    }
}
