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

namespace Space48\DeliveryReturns\Setup;

use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\UpgradeDataInterface;
use Space48\DBUpdates\Model\Eav\Attribute;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;

class UpgradeData implements UpgradeDataInterface
{

    /**
     * Attribute
     *
     * @var Attribute
     */
    private $attribute;

    /**
     * EAV Setup Factory
     *
     * @var EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * Attribute Repository Interface
     *
     * @var AttributeRepositoryInterface
     */
    private $attributeRepository;

    /**
     * UpgradeData constructor.
     *
     * @param EavSetupFactory              $eavSetupFactory
     * @param AttributeRepositoryInterface $attributeRepository
     */
    public function __construct(
        EavSetupFactory $eavSetupFactory,
        AttributeRepositoryInterface $attributeRepository
    ) {
        $this->eavSetupFactory = $eavSetupFactory;
        $this->attributeRepository = $attributeRepository;
        $this->attribute = new Attribute($this->attributeRepository, Product::ENTITY);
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
        if (version_compare($context->getVersion(), '1.2.0', '<')) {
            $this->addAttribute($setup);
            $this->updateAttribute($setup);
            $this->deleteDeprecatedAttributes();
        }
    }

    /**
     * Add New Attributes
     *
     * @param ModuleDataSetupInterface $setup
     *
     * @return void
     */
    private function addAttribute(ModuleDataSetupInterface $setup)
    {
        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);
        /**
         * Add attributes to the eav/attribute
         */

        if (!$this->attribute->getAttributeByCode('man_delivery')) {
            $eavSetup->addAttribute(Product::ENTITY, 'man_delivery',
                [
                    'type'                    => 'int',
                    'backend'                 => '',
                    'frontend'                => '',
                    'label'                   => 'Man Delivery Item',
                    'input'                   => 'select',
                    'class'                   => '',
                    'source'                  => 'Space48\DeliveryReturns\Model\Product\Attribute\Source\ManDelivery',
                    'global'                  => ScopedAttributeInterface::SCOPE_STORE,
                    'visible'                 => true,
                    'required'                => false,
                    'user_defined'            => false,
                    'default'                 => 0,
                    'nullable'                => false,
                    'searchable'              => false,
                    'filterable'              => false,
                    'comparable'              => false,
                    'visible_on_front'        => false,
                    'used_in_product_listing' => false,
                    'unique'                  => false,
                    'apply_to'                => ''
                ]
            );

        }
    }

    /**
     * Update Attribute
     *
     * @param ModuleDataSetupInterface $setup
     *
     * @return void
     */
    private function updateAttribute(ModuleDataSetupInterface $setup)
    {
        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);
        $attribute = $this->attribute->getAttributeByCode('man_delivery');
        if ($attribute){
            $eavSetup->updateAttribute(Product::ENTITY, $attribute->getAttributeId(), 'is_visible_on_front', false);
        }
    }

    /**
     * Delete Unused Attributes
     *
     * @return void
     */
    private function deleteDeprecatedAttributes()
    {
        foreach ($this->getAttributesToDelete() as $attributeCode) {
            if ($this->attribute->getAttributeByCode($attributeCode)) {
                $this->attribute->delete($attributeCode);
            }
        }
    }

    /**
     * Get Attributes to Delete
     *
     * @return array
     */
    private function getAttributesToDelete()
    {
        return ['two_man_text', 'two_man_delivery'];
    }
}
