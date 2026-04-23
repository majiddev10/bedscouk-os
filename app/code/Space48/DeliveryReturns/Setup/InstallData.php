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

use Magento\Catalog\Model\Product;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\InstallDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Space48\DBUpdates\Model\Eav\Attribute;

class InstallData implements InstallDataInterface
{

    /**
     * Attribute
     *
     * @var Attribute
     */
    private $attribute;

    /**
     * EAV setup factory
     *
     * @var  EavSetupFactory
     */
    private $eavSetupFactory;

    /**
     * Attribute Repository Interface
     *
     * @var AttributeRepositoryInterface
     */
    private $attributeRepository;

    /**
     * InstallData constructor.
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
     * {@inheritdoc}
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     */
    public function install(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();
        /** @var \Magento\Eav\Setup\EavSetup $eavSetup */
        $eavSetup = $this->eavSetupFactory->create(['setup' => $setup]);
        $attributeCode = 'deliveries_returns';

        /**
         * Add attributes to the eav/attribute
         */

        if (!$this->attribute->getAttributeByCode($attributeCode)) {
            $eavSetup->addAttribute(Product::ENTITY, $attributeCode,
                [
                    'type'                    => Table::TYPE_TEXT,
                    'backend'                 => '',
                    'frontend'                => '',
                    'label'                   => 'Delivery & Returns',
                    'input'                   => 'textarea',
                    'class'                   => '',
                    'source'                  => '',
                    'global'                  => ScopedAttributeInterface::SCOPE_STORE,
                    'visible'                 => true,
                    'required'                => false,
                    'user_defined'            => false,
                    'default'                 => null,
                    'searchable'              => false,
                    'filterable'              => false,
                    'comparable'              => false,
                    'visible_on_front'        => false,
                    'used_in_product_listing' => false,
                    'wysiwyg_enabled'         => true,
                    'unique'                  => false,
                    'apply_to'                => ''
                ]
            );

        }
        $setup->endSetup();
    }
}
