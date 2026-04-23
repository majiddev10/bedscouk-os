<?php

declare(strict_types=1);

namespace Focus\SalesOrderReportEmail\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Eav\Api\AttributeSetRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\ScopeInterface;

/**
 * @Data
 */
class Data extends AbstractHelper
{
    const XML_PATH_SALES = 'dailysalesconfig/';

    /**
     * @var AttributeSetRepositoryInterface
     */
    private AttributeSetRepositoryInterface $attributeSetRepository;

    /**
     * @param Context $context
     * @param AttributeSetRepositoryInterface $attributeSetRepository
     */
    public function __construct(
        Context                         $context,
        AttributeSetRepositoryInterface $attributeSetRepository,
    )
    {
        $this->attributeSetRepository = $attributeSetRepository;
        parent::__construct($context);
    }

    /**
     * @throws NoSuchEntityException
     */
    public function getAttributeSetNameById($attrSetId): string
    {
        return $this->attributeSetRepository->get($attrSetId)->getAttributeSetName();
    }

    /**
     * @param $attributeSetName
     * @param $productSku
     * @return string
     */
    public function getItemCategory($attributeSetName, $productSku): string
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
        $others = 'Other SKUs';
        $gardenModa = 'Moda SKUs';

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

    /**
     * @param $code
     * @param $storeId
     * @return mixed
     */
    public function getGeneralConfig($code, $storeId = null): mixed
    {
        return $this->getConfigValue(self::XML_PATH_SALES . 'sales_email/' . $code, $storeId);
    }

    /**
     * @param $field
     * @param $storeId
     * @return mixed
     */
    public function getConfigValue($field, $storeId = null): mixed
    {
        return $this->scopeConfig->getValue(
            $field, ScopeInterface::SCOPE_STORE, $storeId
        );
    }
}
