<?php

declare(strict_types=1);

namespace Focus\CategorySorting\Controller\Adminhtml\Index;

use Exception;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory as ProductCollectionFactory;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Catalog\Model\Product\Visibility;
use Focus\CategorySorting\Logger\Logger;

/**
 * @Import
 */
class Import extends Action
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
     * @var JsonFactory
     */
    private JsonFactory $json;

    /**
     * @var Logger
     */
    private Logger $categorySortingLogger;

    /**
     * @param Context $context
     * @param ProductCollectionFactory $productCollectionFactory
     * @param CategoryFactory $categoryFactory
     * @param JsonFactory $json
     * @param Logger $categorySortingLogger
     */
    public function __construct(
        Context                  $context,
        ProductCollectionFactory $productCollectionFactory,
        CategoryFactory          $categoryFactory,
        JsonFactory              $json,
        Logger                   $categorySortingLogger
    )
    {
        parent::__construct($context);
        $this->productCollectionFactory = $productCollectionFactory;
        $this->categoryFactory = $categoryFactory;
        $this->json = $json;
        $this->categorySortingLogger = $categorySortingLogger;
    }

    /**
     * @return ResponseInterface|ResultInterface
     */
    public function execute(): ResultInterface|ResponseInterface
    {
        try {
            $categoryId = $this->getRequest()->getParam('category_id');
            $file = $this->getRequest()->getFiles('csv_file');

            if (!$categoryId || !$file || $file['error'] !== 0) {
                $this->messageManager->addErrorMessage(__('Category and valid CSV file are required.'));
                return $this->_redirect('sort/index/categorysorting');
            }

            $category = $this->categoryFactory->create()->load($categoryId);
            $currentProductPositions = $category->getProductsPosition();
            asort($currentProductPositions, SORT_NUMERIC);

            $productIds = array_keys($currentProductPositions);

            $collection = $this->productCollectionFactory->create();
            $collection->addIdFilter($productIds)
                ->addAttributeToSelect('visibility');

            $visibleProductIds = [];

            foreach ($collection as $product) {
                if ((int)$product->getVisibility() !== Visibility::VISIBILITY_NOT_VISIBLE) {
                    $visibleProductIds[] = (int)$product->getId();
                }
            }

            //filter current product positions to remove not visible individually products
            $currentProductPositions = array_intersect_key(
                $currentProductPositions,
                array_flip($visibleProductIds)
            );

            $filePath = $file['tmp_name'];
            if (($handle = fopen($filePath, 'r')) !== false) {
                fgetcsv($handle);

                $updatedPositions = $currentProductPositions;

                while (($data = fgetcsv($handle)) !== false) {
                    [$csvProductId, $csvSku, $csvNewPosition] = $data;
                    $csvProductId = (int)$csvProductId;
                    $csvNewPosition = (int)$csvNewPosition;

                    $productIdToSkuMap[$csvProductId] = $csvSku;

                    if (!isset($currentProductPositions[$csvProductId])) {
                        continue;
                    }

                    unset($updatedPositions[$csvProductId]);

                    $reordered = [];
                    $inserted = false;
                    $i = 0;

                    foreach ($updatedPositions as $productId => $position) {
                        if ($i === $csvNewPosition && !$inserted) {
                            $reordered[$csvProductId] = $i++;
                            $inserted = true;
                        }
                        $reordered[$productId] = $i++;
                    }

                    if (!$inserted) {
                        $reordered[$csvProductId] = $i;
                    }

                    $updatedPositions = $reordered;
                }

                $category->setPostedProducts($updatedPositions)->save();

                $skuPositions = [];

                foreach ($updatedPositions as $productId => $position) {
                    $sku = $productIdToSkuMap[$productId] ?? null;
                    if ($sku) {
                        $skuPositions[$sku] = $position;
                    }
                }

                $this->categorySortingLogger->info(
                    'Positions updated in category Id ' . $categoryId . ' for following SKUs and positions: ' . json_encode($skuPositions)
                );

                fclose($handle);
            }

            $result = $this->json->create();
            return $result->setData([
                'success' => true,
                'message' => __('Import successful.')
            ]);


        } catch (Exception $e) {
            $this->categorySortingLogger->critical($e);
            $result = $this->json->create();
            return $result->setData([
                'success' => false,
                'message' => __('An error occurred during import.')
            ]);

        }
    }
}
