<?php

declare(strict_types=1);

namespace Focus\CustomShippingMethod\Model\Carrier;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Quote\Model\Quote\Address\RateRequest;
use Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory;
use Magento\Quote\Model\Quote\Address\RateResult\Method;
use Magento\Quote\Model\Quote\Address\RateResult\MethodFactory;
use Magento\Shipping\Model\Carrier\AbstractCarrier;
use Magento\Shipping\Model\Carrier\CarrierInterface;
use Magento\Shipping\Model\Rate\Result;
use Magento\Shipping\Model\Rate\ResultFactory;
use Psr\Log\LoggerInterface;

/**
 * @CustomShipping
 *
 * @package Focus\CustomShippingMethod\Model\Carrier
 */
class CustomShipping extends AbstractCarrier implements CarrierInterface
{
    /**
     * @var string
     */
    protected $_code = 'assembly_shipping';

    protected ResultFactory $_rateResultFactory;
    protected MethodFactory $_rateMethodFactory;


    private LoggerInterface $logger;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param ErrorFactory $rateErrorFactory
     * @param LoggerInterface $logger
     * @param ResultFactory $rateResultFactory
     * @param MethodFactory $rateMethodFactory
     * @param array $data
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        ErrorFactory $rateErrorFactory,
        LoggerInterface $logger,
        ResultFactory $rateResultFactory,
        MethodFactory $rateMethodFactory,
        array $data = []
    ) {
        $this->_rateResultFactory = $rateResultFactory;
        $this->_rateMethodFactory = $rateMethodFactory;
        $this->logger = $logger;

        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data);
    }

    /**
     * @param RateRequest $request
     * @return Result|bool
     */
    public function collectRates(RateRequest $request): Result|bool
    {
        if (!$this->getConfigFlag('active')) {
            return false;
        }

        $attributeSetMatchFound = false;

        $selectedAttributeSets = $this->getConfigData('attribute_set_dropdown');
        $this->logger->info('Selected AttributeSets: ' . $selectedAttributeSets);

        if (!$selectedAttributeSets) {
            $this->logger->info('No AttributeSets selected.');
            return false;
        }

        $selectedAttributeSetIds = explode(',', $selectedAttributeSets);
        $cartItems = $request->getAllItems();
        $this->logger->info('Cart Items', $cartItems);
        $itemSku = [];

        foreach ($cartItems as $item) {
            try {
                if (in_array($item->getSku(), $itemSku)) {
                    continue;
                }

                $itemSku[] = $item->getSku();
                $attributeSetId = $item->getProduct()->getAttributeSetId();
                $availableAttributeSets = array_intersect($selectedAttributeSetIds, (array)$attributeSetId);

                if ($availableAttributeSets) {
                    $attributeSetMatchFound = true;
                }
            } catch (NoSuchEntityException $e) {
                $this->logger->error('Product or category not found for item: ' . $item->getProductId(), [
                    'exception' => $e->getMessage(),
                ]);
            }
        }

        /** @var Result $result */
        $result = $this->_rateResultFactory->create();
        $this->logger->info('Selected matchFound? ' . ($attributeSetMatchFound ? 'Yes' : 'No'));

        if (!$attributeSetMatchFound) {
            return false;
        }

        /** @var Method $method */
        $method = $this->_rateMethodFactory->create();
        $method->setCarrier($this->_code);
        $method->setCarrierTitle($this->getConfigData('title'));
        $method->setMethod($this->_code);
        $method->setMethodTitle($this->getConfigData('method_title'));
        $amount = $this->getConfigData('price');
        $method->setPrice($amount);
        $method->setCost($amount);
        $result->append($method);
        return $result;
    }

    /**
     * @return array
     */
    public function getAllowedMethods()
    {
        return [$this->_code => 'Room of Choice Delivery + Assembly + Packaging Removal (Divan Beds Set only)'];
    }
}
