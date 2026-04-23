<?php

declare(strict_types=1);

namespace Focus\SalesOrderReport\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Catalog\Model\Product;
use Magento\Eav\Api\AttributeSetRepositoryInterface;
use Magento\Catalog\Helper\Data as TaxHelper;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * @class Data
 */
class Data extends AbstractHelper
{
    /**
     * @var Product
     */
    protected $productModel;

    /**
     * @var TaxHelper
     */
    protected $taxHelper;

    /**
     * @var AttributeSetRepositoryInterface
     */
    private $attributeSetRepository;

    /**
     * @param Context $context
     * @param Product $productModel
     * @param AttributeSetRepositoryInterface $attributeSetRepository
     * @param TaxHelper $taxHelper
     */
    public function __construct(
        Context                         $context,
        Product                         $productModel,
        AttributeSetRepositoryInterface $attributeSetRepository,
        TaxHelper                       $taxHelper
    )
    {
        $this->productModel = $productModel;
        $this->taxHelper = $taxHelper;
        $this->attributeSetRepository = $attributeSetRepository;
        parent::__construct($context);
    }

    /**
     * @param $productId
     * @return float
     */
    public function getProductPrice($productId): float
    {
        $product = $this->productModel->load($productId);
        $price = $this->taxHelper->getTaxPrice($product, $product->getFinalPrice(), true);
        return $price;
    }

    /**
     * @throws NoSuchEntityException
     */
    public function getAttributeSetNameById($attrSetId)
    {
        return $this->attributeSetRepository->get($attrSetId)->getAttributeSetName();
    }

    /**
     * @param $attributeSetName
     * @param $productSku
     * @return string
     */
    public function getItemCategory($attributeSetName, $productSku)
    {
        $divanSetsWithAddon = 'Divan, Headboard & Mattress';
        $divanSetsWithoutAddon = 'Divan & Headboard';
        $divanBedsWithAddon = 'Divan & Mattress';
        $divanBedsWithoutAddon = 'Divan Only';
        $fabricBedsWithAddon = 'Beds & Mattress';
        $fabricBeds = 'Beds Only';
        $mattresses = 'Mattress';
        $garden = 'Garden Furniture';
        $headboard = 'Headboard';
        $gardenModa = 'Moda SKUs';
        $others = 'Other SKUs';

        $divanSetNames = [
            'divan set 1',
            'divan set 2',
            'divan set 3',
            'divan set 4',
            'divan set 5'
        ];

        $attributeSetName = strtolower(trim($attributeSetName));

        $hasAddon = str_contains($productSku, '-');

        if ($attributeSetName === 'divan beds') {
            if ($hasAddon) {

                return $divanBedsWithAddon;
            } else {

                return $divanBedsWithoutAddon;
            }

        } elseif ($attributeSetName === 'mattress') {

            return $mattresses;

        } elseif ($attributeSetName === 'garden') {

            return $garden;

        } elseif ($attributeSetName === 'headboards') {

            return $headboard;

        } elseif ($attributeSetName === 'fabric beds') {
            if ($hasAddon) {

                return $fabricBedsWithAddon;
            }

            return $fabricBeds;

        } elseif (in_array($attributeSetName, $divanSetNames)) {
            if ($hasAddon) {

                return $divanSetsWithAddon;
            }

            return $divanSetsWithoutAddon;
        } elseif ($attributeSetName === 'garden moda') {

            return $gardenModa;
        }

        return $others;
    }
}
