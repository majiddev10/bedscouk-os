<?php

declare(strict_types=1);

namespace Focus\StorageAddons\Model\Config;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Catalog\Model\ProductFactory;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Class ConfigurableProducts
 *
 * Provides an option array for configurable child products.
 */
class ConfigurableProducts implements OptionSourceInterface
{
    /**
     * @var Configurable
     */
    private Configurable $configurable;

    /**
     * @var ProductRepositoryInterface
     */
    private ProductRepositoryInterface $productRepository;

    /**
     * @var ProductFactory
     */
    private ProductFactory $productFactory;

    /**
     * Constructor
     *
     * @param Configurable $configurable
     * @param ProductRepositoryInterface $productRepository
     * @param ProductFactory $productFactory
     */
    public function __construct(
        Configurable $configurable,
        ProductRepositoryInterface $productRepository,
        ProductFactory $productFactory
    ) {
        $this->configurable = $configurable;
        $this->productRepository = $productRepository;
        $this->productFactory = $productFactory;
    }

    /**
     * Return options array for configurable product children
     *
     * @return array
     */
    public function toOptionArray(): array
    {
        $options = [];

        try {
            /** Load configurable product by SKU */
            $productInterface = $this->productRepository->get('StorageAddons');

            $configurableProduct = $this->productFactory->create()->load($productInterface->getId());

            if ($configurableProduct->getTypeId() === Configurable::TYPE_CODE) {
                /** Get all child products */
                $childProducts = $this->configurable->getUsedProducts($configurableProduct);

                foreach ($childProducts as $childProduct) {
                    $options[] = [
                        'value' => $childProduct->getId(),
                        'label' => sprintf('%s (%s)', $childProduct->getName(), $childProduct->getSku()),
                    ];
                }
            }
        } catch (NoSuchEntityException $e) {

        }

        return $options;
    }
}
