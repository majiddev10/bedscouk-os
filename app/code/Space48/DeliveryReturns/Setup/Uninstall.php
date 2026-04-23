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
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\Setup\UninstallInterface;
use Space48\DBUpdates\Model\Eav\Attribute;

class Uninstall implements UninstallInterface
{

    /**
     * AttributeRepositoryInterface
     *
     * @var AttributeRepositoryInterface
     */
    private $attributeRepository;

    /**
     * Uninstall constructor.
     *
     * @param AttributeRepositoryInterface $attributeRepository
     */
    public function __construct(AttributeRepositoryInterface $attributeRepository)
    {

        $this->attributeRepository = $attributeRepository;
    }

    /**
     * Invoked when remove-data flag is set during module uninstall.
     *
     * @param SchemaSetupInterface   $setup
     * @param ModuleContextInterface $context
     *
     * @return void
     */
    public function uninstall(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();

        $attribute = new Attribute($this->attributeRepository, Product::ENTITY);

        $attributeCode = 'deliveries_returns';
        if ($attribute->getAttributeByCode($attributeCode)) {
            $attribute->delete($attributeCode);
        }

        $setup->endSetup();
    }

}
