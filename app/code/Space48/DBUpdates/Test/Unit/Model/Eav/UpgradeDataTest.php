<?php
/**
 * Space48_DBUpdates
 *
 * @category    Space48
 * @package     Space48_DBUpdates
 * @Date        04/2017
 * @license     http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @author      @diazwatson
 */

namespace Space48\DBUpdates\Setup;

use Magento\Framework\Setup\UpgradeDataInterface;

class UpgradeDataTest extends \PHPUnit_Framework_TestCase
{

    public function testSetupImplementsUpgradeDataInterface()
    {
        $this->assertArrayHasKey(UpgradeDataInterface::class, class_implements(UpgradeData::class));
    }
}
