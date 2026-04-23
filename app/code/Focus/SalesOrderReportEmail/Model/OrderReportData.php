<?php

declare(strict_types=1);

namespace Focus\SalesOrderReportEmail\Model;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Focus\SalesOrderReportEmail\Helper\Data as SalesOrderReportEmailHelper;

/**
 * @OrderReportData
 */
class OrderReportData
{
    /**
     * @var OrderCollectionFactory
     */
    private OrderCollectionFactory $orderCollectionFactory;

    /**
     * @var SalesOrderReportEmailHelper
     */
    private SalesOrderReportEmailHelper $salesOrderReportEmailHelper;

    /**
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param SalesOrderReportEmailHelper $salesOrderReportEmailHelper
     */
    public function __construct(
        OrderCollectionFactory      $orderCollectionFactory,
        SalesOrderReportEmailHelper $salesOrderReportEmailHelper,
    )
    {
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->salesOrderReportEmailHelper = $salesOrderReportEmailHelper;
    }

    /**
     * @throws NoSuchEntityException
     */
    public function getOrderData(string $date): array
    {
        $from = $date . ' 00:00:00';
        $to = $date . ' 23:59:59';
        $orderCollection = $this->orderCollectionFactory->create()
            ->addFieldToSelect(['entity_id', 'status', 'created_at'])
            ->addFieldToFilter('created_at', ['from' => $from, 'to' => $to])
            ->addFieldToFilter('status', 'processing');

        $itemsTotal = [];

        foreach ($orderCollection as $order) {
            $orderItems = $order->getAllItems();
            foreach ($orderItems as $item) {
                if ($item->getProductType() == 'configurable' && $item->getHasChildren()) {
                    continue;
                }

                if (!$item->getProductId() || !$item->getProduct()) {
                    continue;
                }

                if ($item->getProductType() == 'simple') {
                    $rowTotal = $item->getRowTotal() - $item->getDiscountAmount();
                    $productSku = $item->getSku();
                    $product = $item->getProduct();
                    $attrSetId = $product->getAttributeSetId();
                    $attributeSetName = $this->salesOrderReportEmailHelper->getAttributeSetNameById($attrSetId);
                    $itemCategory = $this->salesOrderReportEmailHelper->getItemCategory($attributeSetName, $productSku);

                    if ($item->getParentItemId()) {
                        $parentItem = $order->getItemById($item->getParentItemId());
                        if ($parentItem && $parentItem->getProductType() == 'configurable') {
                            $productSku = $parentItem->getSku();
                            $attrSetId = $product->getAttributeSetId();
                            $attributeSetName = $this->salesOrderReportEmailHelper->getAttributeSetNameById($attrSetId);
                            $itemCategory = $this->salesOrderReportEmailHelper->getItemCategory($attributeSetName, $productSku);
                            $rowTotal = $parentItem->getRowTotal() - $parentItem->getDiscountAmount();
                        }
                    }

                    $itemsTotal[$itemCategory][] = [
                        'row_total' => $rowTotal
                    ];
                }
            }
        }

        $categories = [
            'Beds & Mattress',
            'Divan, Headboard & Mattress',
            'Beds Only',
            'Mattress',
            'Divan & Headboard',
            'Divan Only',
            'Headboard',
            'Divan & Mattress',
            'Garden Furniture',
            'Moda SKUs',
            'Other SKUs'
        ];

        $categoryTotals = [];
        foreach ($categories as $category) {
            $total = 0;
            if (!empty($itemsTotal[$category])) {
                foreach ($itemsTotal[$category] as $item) {
                    $total += (float)$item['row_total'];
                }
            }
            $categoryTotals[$category] = $total;
        }

        return $categoryTotals;
    }
}
