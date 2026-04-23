<?php

declare(strict_types=1);

namespace FocusHyva\Components\ViewModel;

use Magento\Catalog\Model\Product;
use Magento\ConfigurableProduct\Model\Product\Type\Configurable;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class ConfigurableOptions implements ArgumentInterface
{
    /**
     * Maps the last word of a configurable attribute label (lowercase) to its plural display string.
     * Extend this array to support additional option dimensions without modifying the method logic.
     *
     * @var array<string, string>
     */
    protected array $labelMap = [
        'colour' => 'colours',
        'size'   => 'sizes',
    ];

    /** @var array<int, string> */
    private array $cache = [];

    /**
     * Returns a human-readable label of the available option dimensions for a configurable product.
     *
     * Inspects each configurable attribute label. If the last word is "size" or "colour" it is
     * pluralised and collected. The resulting list is joined with commas and "and", e.g.:
     *   "colours and sizes"  |  "colours"  |  "sizes"
     *
     * Returns an empty string for non-configurable products or when no matching attributes exist.
     * Results are memoized by product ID to avoid N+1 queries on listing pages.
     *
     * @param Product $product
     * @return string  e.g. "colours and sizes"
     */
    public function getMoreOptionsLabel(Product $product): string
    {
        if ($product->getTypeId() !== Configurable::TYPE_CODE) {
            return '';
        }

        $productId = (int) $product->getId();
        if (array_key_exists($productId, $this->cache)) {
            return $this->cache[$productId];
        }

        /** @var Configurable $typeInstance */
        $typeInstance = $product->getTypeInstance();
        $parts = [];

        foreach ($typeInstance->getConfigurableAttributes($product) as $attribute) {
            $label    = (string) $attribute->getLabel();
            $words    = explode(' ', $label);
            $lastWord = strtolower((string) array_pop($words));

            if (isset($this->labelMap[$lastWord])) {
                $parts[] = $this->labelMap[$lastWord];
            }
        }

        if (empty($parts)) {
            return $this->cache[$productId] = '';
        }

        if (count($parts) === 1) {
            return $this->cache[$productId] = $parts[0];
        }

        return $this->cache[$productId] = implode(', ', array_slice($parts, 0, -1)) . ' and ' . $parts[count($parts) - 1];
    }
}