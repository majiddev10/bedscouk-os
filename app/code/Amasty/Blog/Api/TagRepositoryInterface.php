<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Api;

use Amasty\Blog\Api\Data\TagInterface;
use Amasty\Blog\Api\Data\TagSearchResultsInterface;
use Amasty\Blog\Model\ResourceModel\Tag\Collection;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;

/**
 * @api
 */
interface TagRepositoryInterface
{
    /**
     * @param \Amasty\Blog\Api\Data\TagInterface $tag
     *
     * @return \Amasty\Blog\Api\Data\TagInterface
     */
    public function save(TagInterface $tag): TagInterface;

    /**
     * @param int $tagId
     *
     * @return \Amasty\Blog\Api\Data\TagInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $tagId): TagInterface;

    /**
     * @deprecared since version 2.7.0 Now url key can be configured by store view
     * @see \Amasty\Blog\Api\TagRepositoryInterface::getByUrlKeyAndStoreId
     * @param string|null $urlKey
     *
     * @return \Amasty\Blog\Api\Data\TagInterface
     */
    public function getByUrlKey(?string $urlKey): TagInterface;

    /**
     * @param string|null $urlKey
     * @param int|null $storeId
     *
     * @return \Amasty\Blog\Api\Data\TagInterface
     */
    public function getByUrlKeyAndStoreId(?string $urlKey, ?int $storeId = Store::DEFAULT_STORE_ID): TagInterface;

    /**
     * @param \Amasty\Blog\Api\Data\TagInterface $tag
     *
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(TagInterface $tag): bool;

    /**
     * @param int $tagId
     *
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById(int $tagId): bool;

    /**
     * @param array $tags
     *
     * @return \Amasty\Blog\Model\ResourceModel\Tag\Collection
     */
    public function getList(array $tags): Collection;

    /**
     * @return \Amasty\Blog\Api\Data\TagInterface
     */
    public function getTagModel(): TagInterface;

    /**
     * @return \Amasty\Blog\Model\ResourceModel\Tag\Collection
     */
    public function getTagCollection(): Collection;

    /**
     * @param int $postId
     * @param int|null $storeId
     *
     * @return \Amasty\Blog\Model\ResourceModel\Tag\Collection
     */
    public function getTagsByPost(int $postId, ?int $storeId): Collection;

    /**
     * @param array $tagsIds
     *
     * @return \Amasty\Blog\Model\ResourceModel\Tag\Collection
     */
    public function getTagsByIds(array $tagsIds = []): Collection;

    /**
     * @param int|null $storeId
     *
     * @return \Amasty\Blog\Model\ResourceModel\Tag\Collection
     */
    public function getActiveTags(?int $storeId = null): Collection;

    /**
     * @return array
     */
    public function getAllTags(): array;

    /**
     * @param int|null $tagId
     * @param int|null $storeId
     * @param bool $isAddDefaultStore
     *
     * @return \Amasty\Blog\Api\Data\TagInterface
     */
    public function getByIdAndStore(?int $tagId, ?int $storeId = 0, bool $isAddDefaultStore = true): TagInterface;

    /**
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     *
     * @return \Amasty\Blog\Api\Data\TagSearchResultsInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getAll(SearchCriteriaInterface $searchCriteria): TagSearchResultsInterface;
}
