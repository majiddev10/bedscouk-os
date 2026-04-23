<?php

namespace CoxAndCox\Canonical\Block\Cms;

use Magento\Cms\Model\Page;
use Magento\Cms\Model\PageFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\AbstractBlock;
use Magento\Framework\View\Page\Config;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\View\Element\Context;
use CoxAndCox\Canonical\Helper\Config as ConfigHelper;

class Canonical extends AbstractBlock
{
    /**
     * @var Page
     */
    protected $_page;

    /**
     * Store manager
     *
     * @var StoreManagerInterface
     */
    protected $_storeManager;

    /**
     * @var Config
     */
    protected $pageConfig;

    /**
     * Page factory
     *
     * @var PageFactory
     */
    protected $_pageFactory;

    /**
     * @var ConfigHelper
     */
    protected $configHelper;

    /**
     * @param Page $page
     * @param StoreManagerInterface $_storeManager
     * @param PageFactory $_pageFactory
     * @param Config $pageConfig
     * @param Context $context
     * @param ConfigHelper $configHelper
     * @param array $data
     */
    public function __construct(
        Page $page,
        StoreManagerInterface $_storeManager,
        PageFactory $_pageFactory,
        Config $pageConfig,
        Context $context,
        ConfigHelper $configHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->_page = $page;
        $this->_storeManager = $_storeManager;
        $this->_pageFactory = $_pageFactory;
        $this->pageConfig = $pageConfig;
        $this->configHelper = $configHelper;
    }

    /**
     * Retrieve Page instance
     *
     * @return Page
     * @throws NoSuchEntityException
     */
    public function getPage()
    {
        if (!$this->hasData('page')) {
            if ($this->getPageId()) {
                /** @var Page $page */
                $page = $this->_pageFactory->create();
                $page->setStoreId($this->_storeManager->getStore()->getId())->load($this->getPageId(), 'identifier');
            } else {
                $page = $this->_page;
            }
            $this->setData('page', $page);
        }
        return $this->getData('page');
    }

    /**
     * @return AbstractBlock
     * @throws LocalizedException
     */
    protected function _prepareLayout()
    {
        if (!$this->configHelper->isEnabled()) {
            return parent::_prepareLayout();
        }
        try {
            $page = $this->getPage();
        } catch (NoSuchEntityException $e) {
            return parent::_prepareLayout();
        }
        $robots = '';
        if($this->pageConfig->getRobots()){
            $robots = $this->pageConfig->getRobots();
        }
        if($page && $robots !== 'NOINDEX,FOLLOW' && $robots !== 'NOINDEX,NOFOLLOW') {
            $url = $page->getIdentifier();
            if(strpos($url, "?")) {
                $url = substr($url, 0, strpos($url, '?'));
            }
            $url = $this->_urlBuilder->getUrl($url);
            if ($page->getIdentifier() == 'home') {
                $url = str_replace('/home/', '/',$url);
            }
            if($page->getCanonicalUrl()){
                $url = $page->getCanonicalUrl();
            }
            $this->pageConfig->addRemotePageAsset(
                $url,
                'canonical',
                ['attributes' => ['rel' => 'canonical']]
            );

        }
        return parent::_prepareLayout();
    }
}
