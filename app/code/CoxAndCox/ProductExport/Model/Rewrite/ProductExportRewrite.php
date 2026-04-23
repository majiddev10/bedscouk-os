<?php

namespace CoxAndCox\ProductExport\Model\Rewrite;

class ProductExportRewrite extends \Magento\CatalogImportExport\Model\Export\Product
{
    /**
     * Get attributes codes which are appropriate for export and not the part of additional_attributes.
     *
     * @return array
     */
    protected function _getExportMainAttrCodes()
    {
        return array_merge(['product_id'], $this->_exportMainAttrCodes);
    }

    /**
     * Get export data for collection
     *
     * @return array
     * @SuppressWarnings(PHPMD.CyclomaticComplexity)
     * @SuppressWarnings(PHPMD.NPathComplexity)
     * @SuppressWarnings(PHPMD.ExcessiveMethodLength)
     * @SuppressWarnings(PHPMD.UnusedLocalVariable)
     */
    protected function getExportData()
    {
        $productIdSkuData = [];
        $rawData = $this->collectRawData();
        foreach ($rawData as $productData) {
            foreach ($productData as $dataRow) {
                if (isset($dataRow['sku']) && isset($dataRow['product_id'])
                    && $dataRow['sku'] && $dataRow['product_id']) {
                        $productIdSkuData[$dataRow['sku']] = $dataRow['product_id'];
                }
            }
        }
        $exportData = parent::getExportData();
        foreach ($exportData as $exportDataKey => $exportDataArray) {
            if (isset($exportDataArray['sku'])
                && isset($productIdSkuData[$exportDataArray['sku']])
                && $productIdSkuData[$exportDataArray['sku']]) {
                    $exportData[$exportDataKey]['product_id'] = $productIdSkuData[$exportDataArray['sku']];
            }
        }

        return $exportData;
    }
}
