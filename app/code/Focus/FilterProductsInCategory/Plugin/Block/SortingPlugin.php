<?php declare(strict_types=1);

namespace Focus\FilterProductsInCategory\Plugin\Block;

use Focus\FilterProductsInCategory\Model\VisualMerchandiser\Sorting\ConfigurableProduct;
use Magento\VisualMerchandiser\Model\Sorting;
use Magento\VisualMerchandiser\Model\Sorting\SortInterface;

/**
 * @SortingPlugin
 */
class SortingPlugin
{
    /**
     * @var SortInterface[]
     */
    protected array $sortingOptions = [];

    /**
     * @param ConfigurableProduct $configurableProduct
     */
    public function __construct(
        ConfigurableProduct $configurableProduct,

    ) {
        $this->sortingOptions[20] = $configurableProduct;
    }

    /**
     * @param Sorting $subject
     * @param array $result
     * @return array
     */
    public function afterGetSortingOptions(Sorting $subject, array $result): array
    {
        foreach ($this->sortingOptions as $idx => $instance) {
            $result[$idx] = $instance->getLabel();
        }

        return $result;
    }

    /**
     * @param Sorting $subject
     * @param callable $callback
     * @param $sortOption
     * @return SortInterface
     */
    public function aroundGetSortingInstance(Sorting $subject, callable $callback, $sortOption): SortInterface
    {
        if (isset($this->sortingOptions[$sortOption])) {
            return $this->sortingOptions[$sortOption];
        }

        return $callback($sortOption);
    }
}
