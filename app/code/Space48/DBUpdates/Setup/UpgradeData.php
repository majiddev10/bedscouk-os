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

use Magento\Catalog\Model\Product;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\UpgradeDataInterface;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Space48\DBUpdates\Model\Eav\Attribute;
use Magento\Eav\Setup\EavSetupFactory;

class UpgradeData implements UpgradeDataInterface
{

    /**
     * @var AttributeRepositoryInterface
     */
    private $attributeRepository;

    /**
     * EAV setup factory
     *
     * @var EavSetupFactory
     */
    private $eavSetupFactory;


    /**
     * UpgradeData constructor.
     *
     * @param AttributeRepositoryInterface $attributeRepository
     *
     */
    public function __construct(
        AttributeRepositoryInterface $attributeRepository,
        EavSetupFactory $eavSetupFactory
    )
    {
        $this->attributeRepository = $attributeRepository;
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

        $attributeCode = 'promo_image';
        $attribute = new Attribute($this->attributeRepository, Product::ENTITY);
        $attribute->delete($attributeCode);

        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);

        // Add new attributes if they don't exist

        $attributeCode = 'google_shopping_title';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                'google_shopping_title',
                [
                    'type' => 'varchar',
                    'label' => 'Google Shopping Title',
                    'input' => 'text',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }


        $attributeCode = 'google_shopping_description';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'text',
                    'label' => 'Google Shopping Description',
                    'input' => 'textarea',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }


        $attributeCode = 'brand';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'int',
                    'label' => 'Brand',
                    'input' => 'select',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }


        $attributeCode = 'material';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'int',
                    'label' => 'Material',
                    'input' => 'select',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }


        $attributeCode = 'pattern';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'int',
                    'label' => 'Pattern',
                    'input' => 'select',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }

        for ($i = 0; $i < 5; $i++) {

            $attributeCode = 'custom_label_'.$i;

            if ($attribute->getAttributeByCode($attributeCode) == null) {

                $eavSetup->addAttribute(
                    Product::ENTITY,
                    $attributeCode,
                    [
                        'type' => 'varchar',
                        'label' => 'Custom Label '.$i,
                        'input' => 'text',
                        'global' => ScopedAttributeInterface::SCOPE_STORE,
                        'used_in_product_listing' => true,
                        'group' => 'Google Shopping Data',
                        'required' => false
                    ]
                );
            }
        }


        $attributeCode = 'promotion_id';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'varchar',
                    'label' => 'Promotion ID',
                    'input' => 'text',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }


        $attributeCode = 'shipping_width';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'varchar',
                    'label' => 'Shipping Width',
                    'input' => 'text',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }


        $attributeCode = 'shipping_height';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'varchar',
                    'label' => 'Shipping Height',
                    'input' => 'text',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }


        $attributeCode = 'shipping_length';

        if ($attribute->getAttributeByCode($attributeCode) == null) {

            $eavSetup->addAttribute(
                Product::ENTITY,
                $attributeCode,
                [
                    'type' => 'varchar',
                    'label' => 'Shipping Length',
                    'input' => 'text',
                    'global' => ScopedAttributeInterface::SCOPE_STORE,
                    'used_in_product_listing' => true,
                    'group' => 'Google Shopping Data',
                    'required' => false
                ]
            );
        }
    }
}