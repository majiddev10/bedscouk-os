<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Api;

use Amasty\Blog\Api\Data\CategoryInterface as CatInterface;
use Amasty\Blog\Model\ResourceModel\Categories\Collection;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Api\SearchResultsInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;

/**
 * @api
 */
interface CategoryRepositoryInterface
{
    /**
     * @param \Amasty\Blog\Api\Data\CategoryInterface $category
     *
     * @return \Amasty\Blog\Api\Data\CategoryInterface
     */
    public function save(CatInterface $category): CatInterface;

    /**
     * @param int $categoryId
     *
     * @return \Amasty\Blog\Api\Data\CategoryInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $categoryId): CatInterface;

    /**
     * @deprecared since version 2.7.0 Now url key can be configured by store view
     * @see \Amasty\Blog\Api\CategoryRepositoryInterface::getByUrlKeyAndStoreId
     * @param string|null $urlKey
     *
     * @return \Amasty\Blog\Api\Data\CategoryInterface
     */
    public function getByUrlKey(?string $urlKey): CatInterface;

    /**
     * @param string|null $urlKey
     * @param int|null $storeId
     *
     * @return \Amasty\Blog\Api\Data\CategoryInterface
     */
    public function getByUrlKeyAndStoreId(?string $urlKey, ?int $storeId = Store::DEFAULT_STORE_ID): CatInterface;

    /**
     * @return \Amasty\Blog\Api\Data\CategoryInterface
     */
    public function getCategory(): CatInterface;

    /**
     * @param \Amasty\Blog\Api\Data\CategoryInterface $category
     *
     * @throws CouldNotDeleteException
     * @return bool
     */
    public function delete(CatInterface $category): bool;

    /**
     * @param int $categoryId
     *
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     * @return bool
     */
    public function deleteById(int $categoryId): bool;

    /**
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @throws NoSuchEntityException
     * @return \Amasty\Blog\Api\Data\CategorySearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): SearchResultsInterface;

    /**
     * @return array
     */
    public function getAllCategories(): array;

    /**
     * @param int $categoryId
     *
     * @return array
     */
    public function getStores(int $categoryId): array;

    /**
     * @param int $postId
     *
     * @return Collection
     */
    public function getCategoriesByPost(int $postId): Collection;

    /**
     * @param int|null $storeId
     *
     * @return Collection
     */
    public function getActiveCategories(?int $storeId = null): Collection;

    /**
     * @param array $categoryIds
     *
     * @return Collection
     */
    public function getCategoriesByIds(array $categoryIds = []): Collection;

    /**
     * @param int $parentId
     * @param int $limit
     * @param int|null $storeId
     *
     * @throws NoSuchEntityException
     * @return Collection
     */
    public function getChildrenCategories(int $parentId, int $limit = 0, ?int $storeId = null): Collection;

    /**
     * @param int|null $categoryId
     * @param int|null $storeId
     * @param bool $isAddDefaultStore
     *
     * @return \Amasty\Blog\Api\Data\CategoryInterface
     */
    public function getByIdAndStore(?int $categoryId, ?int $storeId = 0, bool $isAddDefaultStore = true): CatInterface;
}
