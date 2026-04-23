<?php
declare(strict_types=1);

namespace Space48\CatalogSearch\Setup\Patch\Data;

use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;

class RemoveFromFilteringAttributes implements DataPatchInterface
{
    /**
     * @var ModuleDataSetupInterface $moduleDataSetup
     */
    private $moduleDataSetup;

    /**
     * @var \Psr\Log\LoggerInterface
     */
    private $logger;

    /**
     * @var \Magento\Catalog\Api\ProductAttributeRepositoryInterface
     */
    private $attributeRepository;

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     */
    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup,
        \Psr\Log\LoggerInterface $logger,
        \Magento\Catalog\Api\ProductAttributeRepositoryInterface $attributeRepository
    ) {
        $this->moduleDataSetup = $moduleDataSetup;
        $this->logger = $logger;
        $this->attributeRepository = $attributeRepository;
    }

    /**
     * Do Upgrade
     *
     * @return void
     */
    public function apply()
    {
        foreach ($this->getAttributes() as $attribute) {

            try {
                $attribute = $this->attributeRepository->get($attribute);

                $attribute->setData('is_searchable', 0);
                $attribute->setData('is_filterable', 0);
                $attribute->setData('is_filterable_in_search', 0);

                $this->attributeRepository->save($attribute);
            } catch (\Exception $e) {
                $this->logger->critical($e->getMessage());
            }
        }
    }

    /**
     * @return array
     */
    private function getAttributes()
    {
        return [
            'old_variant_id',
            'old_product_id',
            'subcode',
            'price_rrp',
            'price_vat_code',
            'optional_page_title',
            'volume_weight'
        ];
    }

    /**
     * @inheritdoc
     */
    public function getAliases()
    {
        return [];
    }

    /**
     * @inheritdoc
     */
    public static function getDependencies()
    {
        return [];
    }
}
