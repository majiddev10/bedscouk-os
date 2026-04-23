<?php declare(strict_types=1);

namespace Focus\FilterProductsInCategory\Model\VisualMerchandiser\Sorting;

use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Catalog\Model\Indexer\Product\Price\DimensionCollectionFactory;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Request\Http;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Indexer\DimensionFactory;
use Magento\Framework\Indexer\ScopeResolver\IndexScopeResolver;
use Magento\Framework\Module\Manager;
use Magento\VisualMerchandiser\Model\Sorting\SortAbstract;
use Magento\VisualMerchandiser\Model\Sorting\SortInterface;
use Psr\Log\LoggerInterface;
/**
 * @ProductType
 */
class ConfigurableProduct extends SortAbstract implements SortInterface
{
    /**
     * @var Http
     */
    private Http $request;

    private CategoryRepositoryInterface $categoryRepository;

    private LoggerInterface $logger;

    /**
     * @param Manager $moduleManager
     * @param Http $request
     * @param CategoryRepositoryInterface $categoryRepository
     * @param ScopeConfigInterface $scopeConfig
     * @param LoggerInterface $logger
     * @param DimensionCollectionFactory|null $dimensionCollectionFactory
     * @param IndexScopeResolver|null $indexScopeResolver
     * @param DimensionFactory|null $dimensionFactory
     */
    public function __construct(
        Manager $moduleManager,
        Http $request,
        CategoryRepositoryInterface $categoryRepository,
        ScopeConfigInterface $scopeConfig,
        LoggerInterface $logger,
        DimensionCollectionFactory $dimensionCollectionFactory = null,
        IndexScopeResolver $indexScopeResolver = null,
        DimensionFactory $dimensionFactory = null
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->request = $request;
        $this->logger = $logger;

        parent::__construct(
            $moduleManager,
            $scopeConfig,
            $dimensionCollectionFactory,
            $indexScopeResolver,
            $dimensionFactory
        );
    }

    /**
     * @inheritDoc
     */
    public function sort(Collection $collection): Collection
    {
        $categoryId = (int)$this->request->getParam('id', 0);
        $category = null;

        if ($categoryId) {

            try {
                $category = $this->categoryRepository->get($categoryId);
            } catch (NoSuchEntityException $e) {
                $this->logger->critical('No Category Found: '.$e->getMessage());
            }

            if ($category->getId()) {
                $productCollection = $category->getProductCollection()
                    ->addFieldToFilter('type_id', ['eq' => 'Configurable']);
                $collection->getSelect()->reset();
                $collection->getSelect()->from(['e' => $productCollection->getSelect()]);
            }
        }

        return $collection;
    }

    /**
     * @inheritDoc
     */
    public function getLabel(): \Magento\Framework\Phrase|string
    {
        return __('Configurable');
    }
}
