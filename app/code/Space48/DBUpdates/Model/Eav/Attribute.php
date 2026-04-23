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

namespace Space48\DBUpdates\Model\Eav;

use Magento\Catalog\Model\Product;
use \Magento\Eav\Api\AttributeRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;

class Attribute
{

    /**
     * Attribute Repository Interface
     *
     * @var AttributeRepositoryInterface
     */
    private $attributeRepository;

    /**
     * Product
     *
     * @var Product
     */
    private $entityTypeCode;

    /**
     * Attribute constructor.
     *
     * @param AttributeRepositoryInterface $attributeRepository
     * @param string                       $entityTypeCode
     */
    public function __construct(
        AttributeRepositoryInterface $attributeRepository,
        string $entityTypeCode
    )
    {
        $this->attributeRepository = $attributeRepository;
        $this->entityTypeCode = $entityTypeCode;
    }

    /**
     * Delete Attribute by Code
     *
     * @param $attributeCode
     */
    public function delete($attributeCode)
    {
        if ($attribute = $this->getAttributeByCode($attributeCode)) {
            $this->attributeRepository->delete($attribute);
        }
    }

    /**
     * Get Attribute by Code
     *
     * @param $attributeCode
     *
     * @return \Magento\Eav\Api\Data\AttributeInterface|null
     */
    public function getAttributeByCode($attributeCode)
    {
        try {
            return $this->attributeRepository->get($this->entityTypeCode, $attributeCode);

        } catch (NoSuchEntityException $e) {
            return null;
        }

    }
}