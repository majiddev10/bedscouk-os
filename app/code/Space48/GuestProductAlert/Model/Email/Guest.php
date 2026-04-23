<?php

declare(strict_types=1);

namespace Space48\GuestProductAlert\Model\Email;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
use Magento\Framework\App\State as AppState;
use Magento\Framework\Exception\LocalizedException;
use Magento\ProductAlert\Block\Email\Stock;
use Magento\ProductAlert\Model\Email as ProductAlertEmail;
use Magento\Store\Model\ScopeInterface;

class Guest
{
    const XML_PATH_EMAIL_IDENTITY_GENERAL = 'trans_email/ident_general/name';

    /**
     * @var \Magento\Framework\App\State;
     */
    private $appState;

    /**
     * @var array
     */
    private $inStockProducts = [];

    /**
     * @var string
     */
    private $customerEmail;

    /**
     * Stock block
     *
     * @var \Magento\ProductAlert\Block\Email\Stock
     */
    private $stockBlock;

    /**
     * Website Model
     *
     * @var \Magento\Store\Model\Website
     */
    private $website;

    /**
     * @var \Magento\Framework\View\LayoutInterface
     */
    private $layout;

    /**
     * @var \Magento\Store\Model\App\Emulation
     */
    private $appEmulation;

    /**
     * Core store config
     *
     * @var \Magento\Framework\App\Config\ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @var \Magento\Framework\Mail\Template\TransportBuilder
     */
    protected $transportBuilder;

    /**
     * @var \Magento\Catalog\Api\ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var \Magento\Framework\Api\SearchCriteriaBuilder
     */
    private $searchCriteriaBuilder;

    public function __construct(
        \Magento\Framework\App\Config\ScopeConfigInterface $scopeConfig,
        \Magento\Framework\View\LayoutInterface $layout,
        \Magento\Store\Model\App\Emulation $appEmulation,
        \Magento\Framework\Mail\Template\TransportBuilder $transportBuilder,
        AppState $appState,
        ProductRepositoryInterface $productRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder
    ) {
        $this->appState = $appState;
        $this->scopeConfig = $scopeConfig;
        $this->layout = $layout;
        $this->appEmulation = $appEmulation;
        $this->transportBuilder = $transportBuilder;
        $this->productRepository = $productRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
    }

    /**
     * Set customer email
     *
     * @param string
     *
     * @return $this
     */
    public function setCustomerEmail(string $email): self
    {
        $this->customerEmail = $email;
        return $this;
    }

    /**
     * Set website model
     *
     * @param \Magento\Store\Model\Website $website
     *
     * @return $this
     */
    public function setWebsite(\Magento\Store\Model\Website $website): self
    {
        $this->website = $website;
        return $this;
    }

    /**
     * Add product (back in stock) to collection
     *
     * @param \Magento\Catalog\Model\Product $product
     *
     * @return $this
     */
    public function addInStockProduct(\Magento\Catalog\Model\Product $product): self
    {
        $this->inStockProducts[$product->getId()] = $product;
        return $this;
    }

    /**
     * Retrieve stock block
     *
     * @return \Magento\ProductAlert\Block\Email\Stock
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    private function getStockBlock(): Stock
    {
        if ($this->stockBlock === null) {
            $this->stockBlock = $this->createBlock(Stock::class);
        }
        return $this->stockBlock;
    }

    /**
     * Clean data
     *
     * @return $this
     */
    public function cleanData(): self
    {
        $this->customerEmail = null;
        $this->inStockProducts = [];

        return $this;
    }

    /**
     * @param $productIds
     *
     * @return bool
     * @throws LocalizedException
     * @throws \Magento\Framework\Exception\MailException
     */
    public function send(): bool
    {
        if ($this->customerEmail === null ||
            $this->inStockProducts === null ||
            (int)count($this->inStockProducts) === 0 ||
            !$this->isValidEmail($this->customerEmail)
        ) {
            return false;
        }

        if (!$this->website ||
            !$this->website->getDefaultGroup() ||
            !$this->website->getDefaultGroup()->getDefaultStore()) {
            return false;
        }

        $store = $this->website->getDefaultStore();
        $storeId = $store->getId();

        if (!$templateId = $this->scopeConfig->getValue(
            ProductAlertEmail::XML_PATH_EMAIL_STOCK_TEMPLATE,
            ScopeInterface::SCOPE_STORE,
            $storeId
        )
        ) {
            return false;
        }

        $this->appEmulation->startEnvironmentEmulation($storeId);

        $this->getStockBlock()->setStore($store)->reset();

        foreach ($this->inStockProducts as $product) {
            $this->getStockBlock()->addProduct($product);
        }
        $block = $this->getStockBlock();

        $alertGrid = $this->appState->emulateAreaCode(
            \Magento\Framework\App\Area::AREA_FRONTEND,
            [$block, 'toHtml']
        );
        $this->appEmulation->stopEnvironmentEmulation();

        $transport = $this->transportBuilder->setTemplateIdentifier($templateId)
            ->setTemplateOptions(
                ['area' => \Magento\Framework\App\Area::AREA_FRONTEND, 'store' => $storeId]
            )
            ->setTemplateVars([
                'customerName' => $this->customerEmail,
                'alertGrid' => $alertGrid,
            ])
            ->setFrom(
                $this->scopeConfig->getValue(
                    ProductAlertEmail::XML_PATH_EMAIL_IDENTITY,
                    ScopeInterface::SCOPE_STORE,
                    $storeId
                )
            )
            ->addTo($this->customerEmail, $this->customerEmail)
            ->getTransport();

        $transport->sendMessage();

        return true;
    }

    /**
     * This validates the email address syntax against the RFC-822 standard
     * https://www.php.net/manual/en/filter.filters.validate.php
     * @param $email
     * @return mixed
     */
    public function isValidEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    /**
     * Create block instance
     *
     * @param string|\Magento\Framework\View\Element\AbstractBlock $block
     *
     * @return \Magento\Framework\View\Element\AbstractBlock
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    private function createBlock($block)
    {
        if (is_string($block)) {
            if (class_exists($block)) {
                $block = $this->layout->createBlock($block);
            }
        }
        if (!$block instanceof \Magento\Framework\View\Element\AbstractBlock) {
            throw new \Magento\Framework\Exception\LocalizedException(__('Invalid block type: %1', $block));
        }

        return $block;
    }
}
