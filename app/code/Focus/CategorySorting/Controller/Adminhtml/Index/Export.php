<?php

declare(strict_types=1);

namespace Focus\CategorySorting\Controller\Adminhtml\Index;

use Exception;
use Focus\CategorySorting\Logger\Logger;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Catalog\Model\Product\Visibility;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;

/**
 * @Export
 */
class Export extends Action
{
    /**
     * @var ProductCollectionFactory
     */
    private ProductCollectionFactory $productCollectionFactory;

    /**
     * @var CategoryFactory
     */
    private CategoryFactory $categoryFactory;

    /**
     * @var Logger
     */
    private Logger $categorySortingLogger;

    /**
     * @var FileFactory
     */
    private FileFactory $fileFactory;

    /**
     * @param Context $context
     * @param ProductCollectionFactory $productCollectionFactory
     * @param CategoryFactory $categoryFactory
     * @param FileFactory $fileFactory
     * @param Logger $categorySortingLogger
     */
    public function __construct(
        Context                  $context,
        ProductCollectionFactory $productCollectionFactory,
        CategoryFactory          $categoryFactory,
        FileFactory              $fileFactory,
        Logger                   $categorySortingLogger
    )
    {
        parent::__construct($context);
        $this->productCollectionFactory = $productCollectionFactory;
        $this->categoryFactory = $categoryFactory;
        $this->fileFactory = $fileFactory;
        $this->categorySortingLogger = $categorySortingLogger;
    }

    /**
     * @return ResponseInterface|ResultInterface
     */
    public function execute(): ResultInterface|ResponseInterface
    {
        try {
            $categoryId = (int)$this->getRequest()->getParam('category_id');
            if (!$categoryId) {
                throw new Exception('Category ID is required.');
            }

            $category = $this->categoryFactory->create()->load($categoryId);
            $positions = $category->getProductsPosition();
            asort($positions, SORT_NUMERIC);
            $productIds = array_keys($positions);

            $collection = $this->productCollectionFactory->create();
            $collection->addAttributeToSelect('sku')
                ->addFieldToFilter('entity_id', ['in' => $productIds])
                ->addAttributeToFilter(
                    'visibility',
                    ['in' => [Visibility::VISIBILITY_BOTH, Visibility::VISIBILITY_IN_CATALOG, Visibility::VISIBILITY_IN_SEARCH]]
                );

            $result = [];

            foreach ($positions as $productId => $position) {
                $product = $collection->getItemById($productId);
                if (!$product) {
                    continue;
                }

                $result[] = [
                    'product_id' => $productId,
                    'sku' => $product->getSku(),
                    'position' => (string)$position
                ];
            }

            $fileName = 'category_sorting_report_' . date('Ymd_His') . '.csv';

            $csvContent = "Product Id,Sku,Position\n";

            foreach ($result as $row) {
                $csvContent .= "{$row['product_id']},{$row['sku']},{$row['position']},\n";
            }

            $this->categorySortingLogger->info('Category Sorting Report is generated at ' . date('Ymd_His'));
            return $this->fileFactory->create(
                $fileName,
                $csvContent,
                DirectoryList::VAR_DIR,
                'text/csv'
            );

        } catch (Exception $e) {
            $this->categorySortingLogger->critical($e);
            $this->messageManager->addErrorMessage(__('An error occurred during export.'));
            return $this->_redirect('sort/index/categorysorting');
        }
    }
}
