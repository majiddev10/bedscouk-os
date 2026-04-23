<?php
/**
 * Space48_StoreSetup
 *
 * @category    Space48
 * @package     Space48_StoreSetup
 * @Date        01/2019
 * @license     http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 * @author      @christopherwilson
 */

namespace Space48\StoreSetup\Setup;

use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\UpgradeDataInterface;
use Magento\Framework\App\Config\Storage\WriterInterface;

class UpgradeData implements UpgradeDataInterface
{
    /**
     * @var WriterInterface
     */
    private $configWriter;


    /**
     * UpgradeData constructor.
     *
     * @param WriterInterface $configWriter
     *
     */
    public function __construct(
        WriterInterface $configWriter
    )
    {
        $this->configWriter = $configWriter;
    }

    /**
     * Upgrades data for a module
     *
     * @param ModuleDataSetupInterface $setup
     * @param ModuleContextInterface   $context
     *
     * @return void
     */
    public function upgrade(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();

        if(version_compare($context->getVersion(), '1.0.0', '<')){
            $this->configWriter->save('web/cookie/cookie_restriction', 0);
        }

        $setup->endSetup();
    }
}