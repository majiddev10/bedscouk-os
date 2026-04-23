<?php declare(strict_types=1);

namespace Space48\GuestProductAlert\Model\ProductAlert;

use Exception;
use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Helper\Data;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\ProductAlert\Model\ProductSalability;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Store\Model\Website;
use Space48\GuestProductAlert\Helper\Product;
use Space48\GuestProductAlert\Model\Email\Guest;
use Space48\GuestProductAlert\Model\Email\GuestFactory;
use Space48\GuestProductAlert\Model\GuestProductAlert;
use Magento\ProductAlert\Model\ResourceModel\Stock\CollectionFactory as StockCollectionFactory;
use Magento\ProductAlert\Model\ResourceModel\Price\CollectionFactory as PriceCollectionFactory;
use Magento\ProductAlert\Model\Mailing\Publisher;
use Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert\CollectionFactory;

class Observer extends \Magento\ProductAlert\Model\Observer
{
    /** @var GuestFactory */
    private $emailGuestFactory;

    /** @var CollectionFactory */
    private $guestProductAlertCollectionFactory;

    /** @var \Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert */
    private $guestProductAlertResourceModel;

    /** @var Product */
    private $productAlertHelper;

    /**
     * @var PriceCollectionFactory
     */
    private $priceCollectionFactory;

    /**
     * @var StockCollectionFactory
     */
    private $stockCollectionFactory;


    /** @var StoreManagerInterface */
    private $storeManager;

    /**
     * @var ScopeConfigInterface
     */
    private $scopeConfig;

    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * @var Magento\ProductAlert\Model\ProductSalability
     */
    private $productSalability;

    public function __construct(
        Data                                                       $catalogData,
        ScopeConfigInterface                                 $scopeConfig,
        StoreManagerInterface                                         $storeManager,
        GuestFactory                                $emailGuestFactory,
        CollectionFactory $guestProductAlertCollectionFactory,
        \Space48\GuestProductAlert\Model\ResourceModel\GuestProductAlert                   $guestProductAlertResourceModel,
        Product                                          $productAlertHelper,
        PriceCollectionFactory                                                             $priceCollectionFactory,
        StockCollectionFactory                                                             $stockCollectionFactory,
        Publisher                                                                          $publisher,
        ProductRepositoryInterface                                    $productRepository,
        ProductSalability                                      $productSalability
    )
    {
        parent::__construct(
            $scopeConfig,
            $storeManager,
            $priceCollectionFactory,
            $stockCollectionFactory,
            $publisher
        );

        $this->emailGuestFactory = $emailGuestFactory;
        $this->guestProductAlertCollectionFactory = $guestProductAlertCollectionFactory;
        $this->guestProductAlertResourceModel = $guestProductAlertResourceModel;
        $this->productAlertHelper = $productAlertHelper;
        $this->storeManager = $storeManager;
        $this->scopeConfig = $scopeConfig;
        $this->productRepository = $productRepository;
        $this->productSalability = $productSalability;
    }

    /**
     * @inheritDoc
     */
    public function process(): void
    {
        $this->_processGuestStock();
        parent::process();
    }

    protected function _processGuestStock(): self
    {
        /** @var Guest $email */
        $email = $this->emailGuestFactory->create();

        foreach ($this->storeManager->getWebsites() as $website) {
            /* @var $website Website */

            if (!$website->getDefaultGroup() || !$website->getDefaultGroup()->getDefaultStore()) {
                continue;
            }
            if (!$this->scopeConfig->getValue(self::XML_PATH_STOCK_ALLOW,
                ScopeInterface::SCOPE_STORE,
                $website->getDefaultGroup()->getDefaultStore()->getId())) {
                continue;
            }
            try {
                $collection = $this->guestProductAlertCollectionFactory->create();
                $collection->setOrder(GuestProductAlert::ALERT_CUSTOMER_EMAIL, 'DESC');

            } catch (Exception $e) {
                $this->_errors[] = $e->getMessage();
                return $this;
            }
            $email->setWebsite($website);

            $previousCustomer = null;

            /** @var GuestProductAlert $alert */
            foreach ($collection as $alert) {
                try {
                    if (!$previousCustomer || $previousCustomer !== $alert->getCustomerEmail()) {

                        $customerEmail = $alert->getCustomerEmail();
                        if ($previousCustomer) {
                            $email->send();
                        }
                        if (!$customerEmail) {
                            continue;
                        }
                        $previousCustomer = $customerEmail;
                        $email->cleanData();
                        $email->setCustomerEmail($customerEmail);
                    } else {
                        $customerEmail = $previousCustomer;
                    }

                    $product = $this->productRepository->getById(
                        $alert->getProductId(),
                        false,
                        $website->getDefaultStore()->getId()
                    );

                    if ($this->productSalability->isSalable($product, $website)) {
                        $email->addInStockProduct($product);
                        $this->guestProductAlertResourceModel->delete($alert);
                    }
                } catch (Exception $e) {
                    $this->_errors[] = $e->getMessage();
                }
            }

            if ($previousCustomer) {
                try {
                    $email->send();
                } catch (Exception $e) {
                    $this->_errors[] = $e->getMessage();
                }
            }
        }
        return $this;
    }
}
