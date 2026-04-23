<?php

declare(strict_types=1);

namespace Focus\PriceValidator\Plugin\Import;

use Closure;
use Magento\CatalogImportExport\Model\Import\Product;
use Magento\Framework\Exception\LocalizedException;

/**
 * @ProductPriceValidatorPlugin
 */
class ProductPriceValidatorPlugin
{
    /**
     *
     * @param Product $subject
     * @param Closure $proceed
     * @param array $rowData
     * @param int $rowNum
     * @return bool
     * @throws LocalizedException
     */
    public function aroundValidateRow(
        Product $subject,
        Closure $proceed,
        array   $rowData,
                $rowNum
    )
    {
        if (
            isset($rowData['sku']) &&
            array_key_exists('price', $rowData) &&
            array_key_exists('special_price', $rowData) &&
            (!isset($rowData['product_type']) || $rowData['product_type'] == 'simple') && // Skip price check if product is other than simple
            !preg_match('/^(S\d+A\d+|OSA\d+)$/', $rowData['sku']) // Skip price check if product belongs to storage addons
        ) {
            if (!isset($rowData['price']) || trim((string)$rowData['price']) === '' || (float)$rowData['price'] <= 0) {
                throw new LocalizedException(
                    __('Unable to start import: "Invalid price (zero, null or empty) for SKU: %1 at row #%2"', $rowData['sku'], $rowNum + 2)
                );
            }

            if (isset($rowData['special_price']) && (trim((string)$rowData['special_price']) !== '' && (float)$rowData['special_price'] == 0)) {
                throw new LocalizedException(
                    __('Unable to start import: "Invalid special price (zero, null or empty) for SKU: %1 at row #%2"', $rowData['sku'], $rowNum + 2)
                );
            }
        }

        return $proceed($rowData, $rowNum);
    }
}
