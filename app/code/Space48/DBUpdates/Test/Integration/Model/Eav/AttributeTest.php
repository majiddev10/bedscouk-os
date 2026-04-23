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

namespace Integration\Model\Eav;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Eav\Attribute as EavCatalogAttribute;
use Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\TestFramework\ObjectManager;
use Space48\DBUpdates\Model\Eav\Attribute;

class AttributeTest extends \PHPUnit_Framework_TestCase
{

    /**
     * @var Attribute
     */
    private $eavAttribute;

    public function setUp()
    {
        $this->eavAttribute = new Attribute($this->getAttributeRepository(), Product::ENTITY);
    }

    private function getAttributeRepository(): AttributeRepositoryInterface
    {
        return ObjectManager::getInstance()->get(AttributeRepositoryInterface::class);
    }

    public function testGetAttributeByCode()
    {
        $attributeCode = 'name';
        $this->assertInstanceOf(EavCatalogAttribute::class, $this->eavAttribute->getAttributeByCode($attributeCode));
    }

    public function testDeleteAttribute()
    {
        $attributeCode = 'potato';
        $this->eavAttribute->delete($attributeCode);

    }


}
