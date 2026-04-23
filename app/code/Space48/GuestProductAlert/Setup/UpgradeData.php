<?php declare(strict_types=1);

namespace Space48\GuestProductAlert\Setup;

use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Eav\Setup\EavSetup;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\UpgradeDataInterface;

class UpgradeData implements UpgradeDataInterface
{
    private $eavSetupFactory;

    public function __construct(
        EavSetupFactory $eavSetupFactory
    ) {
        $this->eavSetupFactory = $eavSetupFactory;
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
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);

        if (version_compare($context->getVersion(), '1.1.0', '<')) {
            $eavSetup->addAttribute(Product::ENTITY, 'enable_alerts', [
                'label'      => 'Enable Product Alerts',
                'group'      => 'Product Details',
                'type'       => 'int',
                'input'      => 'select',
                'source'     => Boolean::class,
                'required'   => false,
                'default'    => Boolean::VALUE_YES,
                'global'     => ScopedAttributeInterface::SCOPE_GLOBAL,
                'sort_order' => 26,
            ]);
        }
    }
}
