<?php declare(strict_types=1);

namespace Focus\CustomShippingMethod\Model\Config\Source;

use Magento\Eav\Model\Config as EavConfig;
use Magento\Framework\Exception\LocalizedException;
use Psr\Log\LoggerInterface;

/**
 * @AttributeSetsList
 */
class AttributeSetsList  implements  \Magento\Framework\Data\OptionSourceInterface
{
    private EavConfig $eavConfig;
    private LoggerInterface $logger;

    /**
     * @param EavConfig $eavConfig
     * @param LoggerInterface $logger
     */
    public function __construct(EavConfig $eavConfig, LoggerInterface $logger)
    {
        $this->eavConfig = $eavConfig;
        $this->logger = $logger;
    }

    /**
     * @return array
     */
    public function toOptionArray():array
    {
        $attributeSets = [];
        $options = [];
        try {
            $attributeSets = $this->eavConfig->getEntityType('catalog_product')->getAttributeSetCollection();
        } catch (LocalizedException $e) {
            $this->logger->critical('Failed to get attribute sets: ' . $e->getMessage());
        }

        foreach ($attributeSets as $set) {
            $options[] = [
                'value' => $set->getId(),
                'label' => $set->getAttributeSetName(),
            ];
        }

        return $options;
    }
}
