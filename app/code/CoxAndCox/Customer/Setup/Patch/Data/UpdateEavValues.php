<?php

namespace CoxAndCox\Customer\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class UpdateEavValues implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface $moduleDataSetup
     */
    private $moduleDataSetup;

    /**
     * @var \Magento\Eav\Model\Config
     */
    private $eavConfig;

    /**
     * @var \Magento\Eav\Model\Entity\TypeFactory
     */
    private $eavEntityTypeFactory;

    /**
     * @var \Psr\Log\LoggerInterface
     */
    private $logger;

    /**
     * UpdateEavValues constructor.
     *
     * @param \Psr\Log\LoggerInterface $logger
     * @param \Magento\Eav\Model\Config $eavConfig
     * @param \Magento\Eav\Model\Entity\TypeFactory $eavEntityTypeFactory
     * @param \Magento\Framework\Setup\ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        \Psr\Log\LoggerInterface $logger,
        \Magento\Eav\Model\Config $eavConfig,
        \Magento\Eav\Model\Entity\TypeFactory $eavEntityTypeFactory,
        ModuleDataSetupInterface $moduleDataSetup
    ) {
        $this->logger = $logger;
        $this->eavConfig = $eavConfig;
        $this->eavEntityTypeFactory = $eavEntityTypeFactory;
        $this->moduleDataSetup = $moduleDataSetup;
    }

    /**
     * @return void
     */
    public function apply()
    {
        try {
            $this->updateCustomerDefaultAttributeSet();
            $this->updateCustomerAttributes();
        } catch (\Exception $e) {
            $this->logger->critical('Error during updating customer EAV values');
            $this->logger->critical($e->getMessage());
        }
    }

    /**
     * @throws \Exception
     */
    private function updateCustomerDefaultAttributeSet()
    {
        $customerEntityType = $this->eavEntityTypeFactory->create()->loadByCode('customer');

        $customerEntityType->setDefaultAttributeSetId(1);
        $customerEntityType->save();
    }

    /**
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    private function updateCustomerAttributes()
    {
        $nostoCustomerReference = $this->eavConfig->getAttribute('customer', 'nosto_customer_reference');

        $nostoCustomerReference->setAttributeSetId(1);
        $nostoCustomerReference->setAttributeGroupId(1);

        $nostoCustomerReference->save();

        $thirdPartyBool = $this->eavConfig->getAttribute('customer', 'third_party_bool');
        $thirdPartyBool->setData(
            'used_in_forms',
            ['adminhtml_customer']
        );

        $thirdPartyBool->save();
    }

    /**
     * @return array
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * @return array
     */
    public static function getDependencies()
    {
        return [];
    }
}
