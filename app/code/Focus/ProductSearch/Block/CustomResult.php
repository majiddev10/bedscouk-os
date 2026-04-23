<?php

declare(strict_types=1);

namespace Focus\ProductSearch\Block;

use Magento\Catalog\Block\Product\ListProduct;
use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Layer;
use Magento\Catalog\Model\Layer\Resolver as LayerResolver;
use Magento\Catalog\Model\Product\Attribute\Source\Status;
use Magento\Catalog\Model\Product\Visibility;
use Magento\CatalogSearch\Helper\Data;
use Magento\CatalogSearch\Model\ResourceModel\Fulltext\Collection;
use Magento\Framework\Phrase;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use Magento\Search\Model\Query;
use Magento\Search\Model\QueryFactory;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Framework\Api\SearchCriteriaBuilderFactory;

/**
 * @CustomResult
 */
class CustomResult extends Template
{
    /**
     * Catalog Product collection
     *
     * @var Collection
     */
    protected $productCollection;

    /**
     * Catalog search data
     *
     * @var Data
     */
    protected $catalogSearchData;

    /**
     * Catalog layer
     *
     * @var Layer
     */
    protected $catalogLayer;

    /**
     * @var QueryFactory
     */
    protected $productCollectionFactory;

    /**
     * @var QueryFactory
     */
    protected $queryFactory;

    private $categoryFactory;

    /**
     * @var SearchCriteriaBuilderFactory
     */
    protected $searchCriteriaBuilderFactory;

    /**
     * @param Context $context
     * @param LayerResolver $layerResolver
     * @param Data $catalogSearchData
     * @param QueryFactory $queryFactory
     * @param array $data
     */
    public function __construct(
        Context                                $context,
        LayerResolver                          $layerResolver,
        Data                                   $catalogSearchData,
        QueryFactory                           $queryFactory,
        CollectionFactory                      $productCollectionFactory,
        SearchCriteriaBuilderFactory           $searchCriteriaBuilderFactory,
        \Magento\Catalog\Model\CategoryFactory $categoryFactory,
        array                                  $data = []
    )
    {
        $this->catalogLayer = $layerResolver->get();
        $this->catalogSearchData = $catalogSearchData;
        $this->productCollectionFactory = $productCollectionFactory;
        $this->searchCriteriaBuilderFactory = $searchCriteriaBuilderFactory;
        $this->queryFactory = $queryFactory;
        $this->categoryFactory = $categoryFactory;
        parent::__construct($context, $data);
    }

    /**
     * Retrieve additional blocks html
     *
     * @return string
     */
    public function getAdditionalHtml()
    {
        return $this->getLayout()->getBlock('search_result_list')->getChildHtml('additional');
    }

    /**
     * Set search available list orders
     *
     * @return $this
     */
    public function setListOrders()
    {
        $category = $this->catalogLayer->getCurrentCategory();
        /* @var $category Category */
        $availableOrders = $category->getAvailableSortByOptions();
        unset($availableOrders['position']);
        $availableOrders['relevance'] = __('Relevance');

        $this->getListBlock()->setAvailableOrders(
            $availableOrders
        )->setDefaultDirection(
            'desc'
        )->setDefaultSortBy(
            'relevance'
        );

        return $this;
    }

    /**
     * Retrieve search list toolbar block
     *
     * @return ListProduct
     */
    public function getListBlock()
    {
        return $this->getChildBlock('search_result_list');
    }

    /**
     * Set available view mode
     *
     * @return $this
     */
    public function setListModes()
    {
        $test = $this->getListBlock();
        $test->setModes(['grid' => __('Grid'), 'list' => __('List')]);
        return $this;
    }

    /**
     * Retrieve Search result list HTML output
     *
     * @return string
     */
    public function getProductListHtml()
    {
        return $this->getChildHtml('search_result_list');
    }

    /**
     * Retrieve search result count
     *
     * @return string
     */
    public function getResultCount()
    {
        if (!$this->getData('result_count')) {
            $size = $this->_getProductCollection()->getSize();
            $this->_getQuery()->saveNumResults($size);
            $this->setResultCount($size);
        }
        return $this->getData('result_count');
    }

    /**
     * Retrieve loaded category collection
     *
     * @return Collection
     */
    protected function _getProductCollection()
    {
        $layoutHandles = $this->getLayout()->getUpdate()->getHandles();
        if (in_array('catalogsearch_result_index', $layoutHandles)) {
            // Create a product collection
            $productCollection = $this->productCollectionFactory->create();

            // Get the current search query
            $query = $this->queryFactory->get();
            $queryText = $query->getQueryText();

            $collection = $this->categoryFactory->create()->getCollection()
                ->addAttributeToFilter('name', $queryText)->setPageSize(1);

            if ($collection->getSize()) {
                $categoryId = $collection->getFirstItem()->getId();
                $category = $this->categoryFactory->create()->load($categoryId);
                $productCollection->addAttributeToSelect('*');
                $productCollection->addCategoryFilter($category);
                $productCollection->addAttributeToFilter('visibility', \Magento\Catalog\Model\Product\Visibility::VISIBILITY_BOTH);
                $productCollection->addAttributeToFilter('status', \Magento\Catalog\Model\Product\Attribute\Source\Status::STATUS_ENABLED);
            }

            // Apply the search filters to the product collection
            if ($collection->getSize() == 0) {
                $productCollection->addAttributeToSelect('*')
                    ->addAttributeToFilter('name', ['like' => '%' . $queryText . '%'])
                    ->addAttributeToFilter('visibility', ['in' => Visibility::VISIBILITY_BOTH])
                    ->addAttributeToFilter('status', ['in' => Status::STATUS_ENABLED]);
            }

            $this->_productCollection = $productCollection;

            if (!$productCollection->getItems()) {
                $productCollectionNew = $this->productCollectionFactory->create();

                $productCollectionNew->addAttributeToSelect('*')
                    ->addAttributeToFilter('sku', ['eq' => $queryText])
                    ->addAttributeToFilter('visibility', ['in' => Visibility::VISIBILITY_BOTH])
                    ->addAttributeToFilter('status', ['in' => Status::STATUS_ENABLED]);

                $this->_productCollection = $productCollectionNew;
            }
        } else {
            if ($this->_productCollection === null) {
                $this->_productCollection = $this->initializeProductCollection();
            }
        }

        return $this->_productCollection;
    }

    /**
     * Retrieve query model object
     *
     * @return Query
     */
    protected function _getQuery()
    {
        return $this->queryFactory->get();
    }

    /**
     * Retrieve No Result or Minimum query length Text
     *
     * @return Phrase|string
     */
    public function getNoResultText()
    {
        if ($this->catalogSearchData->isMinQueryLength()) {
            return __('Minimum Search query length is %1', $this->_getQuery()->getMinQueryLength());
        }
        return $this->_getData('no_result_text');
    }

    /**
     * Retrieve Note messages
     *
     * @return array
     */
    public function getNoteMessages()
    {
        return $this->catalogSearchData->getNoteMessages();
    }

    /**
     * Prepare layout
     *
     * @return $this
     */
    protected function _prepareLayout()
    {
        $title = $this->getSearchQueryText();
        $this->pageConfig->getTitle()->set($title);
        // add Home breadcrumb
        $breadcrumbs = $this->getLayout()->getBlock('breadcrumbs');
        if ($breadcrumbs) {
            $breadcrumbs->addCrumb(
                'home',
                [
                    'label' => __('Home'),
                    'title' => __('Go to Home Page'),
                    'link' => $this->_storeManager->getStore()->getBaseUrl()
                ]
            )->addCrumb(
                'search',
                ['label' => $title, 'title' => $title]
            );
        }

        return parent::_prepareLayout();
    }

    /**
     * Get search query text
     *
     * @return Phrase
     */
    public function getSearchQueryText()
    {
        return __("Search results for: '%1'", $this->catalogSearchData->getEscapedQueryText());
    }
}
