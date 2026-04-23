<?php

declare(strict_types=1);

namespace Focus\SalesOrderReport\Controller\Adminhtml\Report;

use DateTime;
use Exception;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Customer\Model\Session;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Filesystem;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\ResultFactory;
use Focus\SalesOrderReport\Model\ReportFactory;
use Magento\Sales\Model\ResourceModel\Order\CollectionFactory as OrderCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Backend\Model\Auth\Session as AuthSession;
use Magento\Customer\Api\GroupRepositoryInterface;
use Magento\Customer\Api\CustomerRepositoryInterface;
use Focus\SalesOrderReport\Helper\Data as SalesOrderReportHelper;
use Psr\Log\LoggerInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;

/**
 * @class Export
 */
class Export extends Action
{
    /**
     * @var FileFactory
     */
    private $fileFactory;
    /**
     * @var Filesystem
     */
    private $filesystem;
    /**
     * @var OrderCollectionFactory
     */
    private $orderCollectionFactory;
    /**
     * @var ProductCollectionFactory
     */
    private $productCollectionFactory;
    /**
     * @var ReportFactory
     */
    private $reportFactory;
    private AuthSession $authSession;

    private $customerSession;

    private $groupRepository;

    private $customerRepository;

    private $salesOrderReportHelper;

    private \Psr\Log\LoggerInterface $logger;

    private ProductRepositoryInterface $productRepository;

    /**
     * @param Context $context
     * @param SalesOrderReportHelper $salesOrderReportHelper
     * @param FileFactory $fileFactory
     * @param Filesystem $filesystem
     * @param OrderCollectionFactory $orderCollectionFactory
     * @param ProductCollectionFactory $productCollectionFactory
     * @param ReportFactory $reportFactory
     * @param AuthSession $authSession
     * @param Session $customerSession
     * @param GroupRepositoryInterface $groupRepository
     * @param CustomerRepositoryInterface $customerRepository
     * @param LoggerInterface $logger
     */
    public function __construct(
        Context                         $context,
        SalesOrderReportHelper       $salesOrderReportHelper,
        FileFactory                     $fileFactory,
        Filesystem                      $filesystem,
        OrderCollectionFactory          $orderCollectionFactory,
        ProductCollectionFactory        $productCollectionFactory,
        ReportFactory                   $reportFactory,
        AuthSession                     $authSession,
        \Magento\Customer\Model\Session $customerSession,
        GroupRepositoryInterface        $groupRepository,
        CustomerRepositoryInterface     $customerRepository,
        LoggerInterface                 $logger,
        ProductRepositoryInterface       $productRepository
    )
    {
        $this->fileFactory = $fileFactory;
        $this->salesOrderReportHelper = $salesOrderReportHelper;
        $this->filesystem = $filesystem;
        $this->orderCollectionFactory = $orderCollectionFactory;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->reportFactory = $reportFactory;
        $this->authSession = $authSession;
        $this->customerSession = $customerSession;
        $this->groupRepository = $groupRepository;
        $this->customerRepository = $customerRepository;
        $this->productRepository = $productRepository;
        $this->logger = $logger;
        parent::__construct($context);
    }


    /**
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        try {

            $userId = $this->authSession->getUser()->getId();
            $startDate = $this->getRequest()->getParam('start_date');
            $endDate = $this->getRequest()->getParam('end_date');

            if (!$startDate || !$endDate) {
                return $this->jsonResponse(['success' => false, 'message' => __('Start date, end date, and report type are required.')]);
            }

            $currentDate = (new DateTime())->format('Y-m-d');

            if ($startDate > $currentDate || $endDate > $currentDate) {
                return $this->jsonResponse([
                    'success' => false,
                    'message' => __('You cannot select a future date.')
                ]);
            }

            if (strtotime($startDate) > strtotime($endDate)) {
                return $this->jsonResponse(['success' => false, 'message' => __('The start date cannot be later than the end date.')]);
            }

            $endDate = (new DateTime($endDate))->modify('+1 day')->format('Y-m-d');

            /** Generate filename based on report type */
            $fileName = 'sales_order_report_' . date('Y-m-d H:i:s') . '.csv';
            $todayDir = (new \DateTime())->format('Y-m-d');
            $csvDir = 'csv/' . $todayDir;
            $directory = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
            $filePath = $csvDir . '/' . $fileName;


            if (!$directory->isExist($csvDir)) {
                $directory->create($csvDir);
            }

            $stream = $directory->openFile($filePath, 'w+');

            $csvHeader = [
                'Item ID', 'Order ID', 'Purchase Date', 'Purchase Point', 'Status', 'Product SKU', 'Item Category',
                'Qty Ordered', 'Item Original Price', 'Item Price', 'Item Subtotal', 'Item Tax Amount', 'Item Discount Amount', 'Item Row Total', 'Payment Method', 'Shipping and Handling', 'Subtotal', 'Order Grand Total (Base)', 'Order Grand Total (Purchase)',
                'Customer Name', 'Customer Email', 'Customer Group', 'Shipping Information', 'Bill-to Name', 'Billing Address',
                'Ship-to Name', 'Shipping Address',
            ];
            $stream->writeCsv($csvHeader);

            $currentPage = 1;
            $pageSize = 500;

            do {
                $orderCollection = $this->orderCollectionFactory->create()
                    ->addFieldToSelect([
                        'entity_id', 'increment_id', 'created_at', 'store_id', 'status', 'base_grand_total', 'grand_total', 'shipping_incl_tax', 'subtotal', 'customer_email', 'shipping_description', 'customer_id', 'customer_is_guest'
                    ])
                    ->addFieldToFilter('created_at', ['gteq' => $startDate])
                    ->addFieldToFilter('created_at', ['lteq' => $endDate])
                    ->setCurPage($currentPage)
                    ->setPageSize($pageSize);

                foreach ($orderCollection as $order) {
                    $totalOrders = $orderCollection->getSize();

                    if ($totalOrders > 10000) {
                        return $this->jsonResponse([
                            'success' => false,
                            'message' => __('Too many orders to export. Please narrow down your date range to export orders below 10,000.')
                        ]);
                    }

                    $billingAddress = $order->getBillingAddress();
                    $shippingAddress = $order->getShippingAddress();

                    $billToName = $billingAddress ? $billingAddress->getFirstname() . ' ' . $billingAddress->getLastname() : 'N/A';
                    $shipToName = $shippingAddress ? $shippingAddress->getFirstname() . ' ' . $shippingAddress->getLastname() : 'N/A';

                    $billingCompleteAddress = $billingAddress ? implode(' ', $billingAddress->getStreet()) . ', ' . $billingAddress->getCity() . ', ' . $billingAddress->getPostcode() : 'N/A';
                    $shippingCompleteAddress = $shippingAddress ? implode(' ', $shippingAddress->getStreet()) . ', ' . $shippingAddress->getCity() . ', ' . $shippingAddress->getPostcode() : 'N/A';

                    $customerName = $order->getCustomerFirstname() ? $order->getCustomerName() : $billingAddress->getFirstname() . ' ' . $billingAddress->getLastname();
                    $customerGroupName = $order->getCustomerIsGuest() ? 'Not Logged In' : 'Logged In';

                    $orderItems = $order->getAllItems();
                    $firstItem = true;

                    foreach ($orderItems as $item) {

                        if ($item->getProductType() == 'configurable' && $item->getHasChildren()) {
                            continue;
                        }

                        if (!$item->getProductId() || !$item->getProduct()) {
                            continue;
                        }

                        // Process only simple products
                        if ($item->getProductType() == 'simple') {

                            $originalPrice = $item->getOriginalPrice();
                            $price = $item->getPrice();
                            $subTotal = $item->getRowTotal();
                            $taxAmount = $item->getTaxAmount();
                            $discountAmount = $item->getDiscountAmount();
                            $rowTotal = $item->getRowTotal() - $item->getDiscountAmount();

                            $productSku = $item->getSku();
                            $product = $item->getProduct();
                            $attrSetId = $product->getAttributeSetId();
                            $attributeSetName = $this->salesOrderReportHelper->getAttributeSetNameById($attrSetId);
                            $itemCategory = $this->salesOrderReportHelper->getItemCategory($attributeSetName, $productSku);

                            if ($item->getParentItemId()) {
                                $parentItem = $order->getItemById($item->getParentItemId());
                                if ($parentItem && $parentItem->getProductType() == 'configurable') {

                                    //to get item category
                                    $productSku = $parentItem->getSku();;
                                    $attrSetId = $product->getAttributeSetId();
                                    $attributeSetName = $this->salesOrderReportHelper->getAttributeSetNameById($attrSetId);
                                    $itemCategory = $this->salesOrderReportHelper->getItemCategory($attributeSetName, $productSku);

                                    $originalPrice = $parentItem->getOriginalPrice();
                                    $price = $parentItem->getPrice();
                                    $subTotal = $parentItem->getRowTotal();
                                    $taxAmount = $parentItem->getTaxAmount();
                                    $discountAmount = $parentItem->getDiscountAmount();
                                    $rowTotal = $parentItem->getRowTotal() - $parentItem->getDiscountAmount();

                                }
                            }

                            $qtyOrdered = $item->getQtyOrdered();

                            $csvData = [
                                $item->getItemId(),
                                $order->getIncrementId(),
                                $order->getCreatedAt(),
                                $order->getStore()->getName(),
                                $order->getStatus(),
                                $productSku,
                                $itemCategory,
                                $qtyOrdered,
                                $originalPrice,
                                $price,
                                $subTotal,
                                $taxAmount,
                                $discountAmount,
                                $rowTotal,
                                $order->getPayment()->getMethod(),
                                $order->getShippingInclTax(),
                                $order->getSubtotal(),
                                $firstItem ? $order->getBaseGrandTotal() : 0,
                                $firstItem ? $order->getGrandTotal() : 0,
                                $customerName,
                                $order->getCustomerEmail(),
                                $customerGroupName,
                                $order->getShippingDescription(),
                                $billToName,
                                $billingCompleteAddress,
                                $shipToName,
                                $shippingCompleteAddress,
                            ];

                            $firstItem = false;

                            $stream->writeCsv($csvData);
                        }
                    }
                }

                $orderCollection->clear();
                $currentPage++;
            } while ($currentPage <= $orderCollection->getLastPageNumber());

            $stream->close();

            /** Save report details to the database */
            $reportModel = $this->reportFactory->create();
            $reportModel->setData([
                'file_path' => $filePath,
                'report_from_to_date' => $startDate . ' to ' . $endDate,
                'user_id' => $userId,
                'created_at' => (new DateTime())->format('Y-m-d H:i:s')
            ]);
            $reportModel->save();

            $url = $this->getUrl('salesorderreport/report/download', ['file' => $fileName]);
            return $this->jsonResponse(['success' => true, 'url' => $url]);

        } catch (LocalizedException $e) {
            return $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        } catch (Exception $e) {
            $this->logger->critical($e);
            return $this->jsonResponse(['success' => false, 'message' => __('An error occurred. Please try again.')]);
        }

    }

    /**
     * @param array $data
     * @return ResultInterface
     */
    private function jsonResponse(array $data): ResultInterface
    {
        $result = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $result->setData($data);
        return $result;
    }
}
