<?php
/**
 * Hyvä Themes - https://hyva.io
 * Copyright © Hyvä Themes. All rights reserved.
 * See COPYING.txt for license details.
 */

declare(strict_types=1);

namespace FocusHyva\Navigation\ViewModel;

use function array_map as map;
use function array_merge as merge;
use function array_unique as unique;
use function array_values as values;
use Hyva\Theme\Service\Navigation as NavigationService;
use Magento\Framework\Data\Tree\Node;
use Magento\Framework\Data\Tree\Node\Collection;
use Magento\Framework\DataObject\IdentityInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Navigation implements ArgumentInterface, IdentityInterface
{
    /**
     * Cache tag to use instead of category tags  if more than 200 categories are rendered in the navigation.
     */
    public const CACHE_TAG = 'hyva_nav';

    /**
     * URL keys of top-level categories to hide from the navigation menu.
     *
     * Example:
     *   'outlet',
     */
    private const EXCLUDED_URL_KEYS = [
         'outlet',
         'sofa-beds',
         'pet-beds'
    ];

    /**
     * Custom sort order for top-level menu items, keyed by URL key.
     *
     *   Positive → front of menu, ascending  (10 before 20)
     *   Omitted  → middle, in default Magento position order
     *   Negative → end of menu, descending   (-10 before -20, so -20 is last)
     *
     * Example:
     *   'beds'       => 10,   // first
     *   'mattresses' => 20,   // second
     *   // sofas, bedroom → middle (default order)
     *   'clearance'  => -10,  // second to last
     *   'sale'       => -20,  // last
     */
    private const CATEGORY_ORDER = [
         'garden'       => -10,
    ];

    /**
     * @var NavigationService
     */
    private $navigationService;

    /**
     * @var bool|int
     */
    private $requestedMaxLevel;

    /**
     * @var string[]
     */
    private $cacheIdentities;

    /**
     * The maximum number of category cache identities to return before using a single hyva_nav cache tag instead.
     *
     * @var int
     */
    private $maxCategoryCacheTags;

    /**
     * Save Navigation cache so if used twice with the same settings resolve the same data
     *
     * @var array
     */
    private $requestLevelCache = [];

    public function __construct(NavigationService $navigationService, int $maxCategoryCacheTags = 200)
    {
        $this->navigationService = $navigationService;
        $this->maxCategoryCacheTags = $maxCategoryCacheTags;
    }

    /**
     * @param bool|int $maxLevel
     * @return array|false
     * @throws LocalizedException
     * @throws NoSuchEntityException
     */
    public function getNavigation($maxLevel = false)
    {
        $maxLevel = (int) $maxLevel;
        if (isset($this->requestLevelCache[$maxLevel])) {
            return $this->requestLevelCache[$maxLevel];
        }

        $menuTree = $this->navigationService->getMenuTree($maxLevel);
        $menuData = $this->processCacheIdentities($this->getMenuData($menuTree), $maxLevel);

        $menuData = $this->excludeByUrlKey($menuData);
        $menuData = $this->sortByUrlKey($menuData);

        return $this->requestLevelCache[$maxLevel] = $menuData;
    }

    /**
     * Extract the URL key (last path segment, without extension) from a full category URL.
     */
    private function urlKey(string $url): string
    {
        $path = rtrim((string) parse_url($url, PHP_URL_PATH), '/');
        $segment = basename($path);
        // Strip optional .html suffix used in some Magento URL configurations
        return preg_replace('/\.html$/', '', $segment);
    }

    /**
     * Remove top-level categories whose URL key is in EXCLUDED_URL_KEYS.
     */
    private function excludeByUrlKey(array $menuData): array
    {
        if (empty(self::EXCLUDED_URL_KEYS)) {
            return $menuData;
        }

        return array_filter($menuData, function (array $item): bool {
            return !in_array($this->urlKey($item['url'] ?? ''), self::EXCLUDED_URL_KEYS, true);
        });
    }

    /**
     * Re-order top-level categories according to CATEGORY_ORDER.
     *
     * Sorting rules:
     *   Positive values  → appear first, sorted ascending  (10 before 20)
     *   No value (null)  → appear in the middle, in default Magento position order
     *   Negative values  → appear last, sorted descending  (-10 before -20)
     *
     * Example: [beds(10), mattresses(20), sofas, bedroom, clearance(-10), sale(-20)]
     */
    private function sortByUrlKey(array $menuData): array
    {
        if (empty(self::CATEGORY_ORDER)) {
            return $menuData;
        }

        uasort($menuData, function (array $a, array $b): int {
            $posA = self::CATEGORY_ORDER[$this->urlKey($a['url'] ?? '')] ?? null;
            $posB = self::CATEGORY_ORDER[$this->urlKey($b['url'] ?? '')] ?? null;

            $groupA = $this->sortGroup($posA);
            $groupB = $this->sortGroup($posB);

            // Different groups — lower group number appears first
            if ($groupA !== $groupB) {
                return $groupA <=> $groupB;
            }

            // Same group: positives ascending, defaults by Magento position, negatives descending
            return match ($groupA) {
                0 => $posA <=> $posB,                                         // positives: 10, 20, 30
                2 => $posB <=> $posA,                                         // negatives: -10, -20 (desc)
                default => ($a['position'] ?? 0) <=> ($b['position'] ?? 0),  // defaults: Magento order
            };
        });

        return $menuData;
    }

    /**
     * Return sort group for a position value.
     *   0 = positive or zero (front)
     *   1 = null/unset (middle)
     *   2 = negative (back)
     */
    private function sortGroup(?int $pos): int
    {
        if ($pos === null) {
            return 1;
        }
        return $pos >= 0 ? 0 : 2;
    }

    private function flattenTree(array $categories, array $acc = []): array
    {
        foreach ($categories as $category) {
            $id = substr($category['id'], strrpos($category['id'], '-') + 1);
            $acc['c' . $id] = [
                'url' => $category['url'],
                'name' => $category['name'],
                'path' => $category['path'] ?? '',
            ];
            $acc = $this->flattenTree($category['childData'] ?? [], $acc);
        }
        return $acc;
    }

    public function getCategories($maxLevel = false): array
    {
        return $this->flattenTree($this->getNavigation($maxLevel));
    }

    /**
     * @param Node $menuTree
     * @return array
     */
    protected function getMenuData(Node $menuTree)
    {
        $children = $menuTree->getChildren();
        $childLevel = $this->getChildLevel($menuTree->getLevel());
        $this->removeChildrenWithoutActiveParent($children, $childLevel);
        $parentPositionClass = $menuTree->getPositionClass();

        $output = [];

        /** @var Node $child */
        foreach ($children as $child) {
            $child->setPosition($parentPositionClass);
            $child->setData('childData', $this->addSubMenu($child));
            $output[$child->getId()] = ($child->getData());
        }

        return $output;
    }

    /**
     * @param $child
     * @return array
     */
    protected function addSubMenu($child)
    {
        if (!$child->hasChildren()) {
            return [];
        }

        return $this->getMenuData($child);
    }

    /**
     * @param Collection $children
     * @param int $childLevel
     */
    protected function removeChildrenWithoutActiveParent(Collection $children, int $childLevel): void
    {
        /** @var Node $child */
        foreach ($children as $child) {
            if ($childLevel === 0 && $child->getData('is_parent_active') === false) {
                $children->delete($child);
            }
        }
    }

    /**
     * @param $parentLevel
     * @return int
     */
    protected function getChildLevel($parentLevel): int
    {
        return $parentLevel === null ? 0 : $parentLevel + 1;
    }

    private function processCacheIdentities(array $menuData, $maxLevel): array
    {
        if ($this->isNewMaxLevel($maxLevel) && !empty($menuData)) {
            $this->requestedMaxLevel = $maxLevel;
            $this->cacheIdentities = unique(merge(...values(map([$this, 'extractCacheIdentities'], $menuData))));
        }
        return map([$this, 'removeCacheIdentities'], $menuData);
    }

    private function isNewMaxLevel($maxLevel): bool
    {
        return !isset($this->cacheIdentities) || ( // this is the first request
                $this->requestedMaxLevel !== false && // previous requests where not unlimited
                $maxLevel > $this->requestedMaxLevel // this request has a higher limit than previous ones
            );
    }

    private function extractCacheIdentities(array $menuData): array
    {
        $identities = $menuData['identities'] ?? [];
        return merge($identities, ...values(map([$this, 'extractCacheIdentities'], $menuData['childData'] ?? [])));
    }

    private function removeCacheIdentities(array $menuData): array
    {
        $menuData['childData'] = map([$this, 'removeCacheIdentities'], $menuData['childData'] ?? []);
        unset($menuData['identities']);

        return $menuData;
    }

    /**
     * @return string[]
     */
    public function getIdentities()
    {

        return $this->cacheIdentities && count($this->cacheIdentities) > $this->maxCategoryCacheTags
            ? [self::CACHE_TAG]
            : $this->cacheIdentities ?? [];
    }
}
