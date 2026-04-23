<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Api;

use Amasty\Blog\Api\Data\PostInterface;
use Amasty\Blog\Api\Data\PostSearchResultsInterface;
use Amasty\Blog\Model\ResourceModel\Posts\Collection;
use Magento\Framework\Api\Search\SearchCriteriaInterface;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;

/**
 * @api
 */
interface PostRepositoryInterface
{
    /**
     * @param \Amasty\Blog\Api\Data\PostInterface $post
     *
     * @return \Amasty\Blog\Api\Data\PostInterface
     */
    public function save(PostInterface $post): PostInterface;

    /**
     * @param int $postId
     *
     * @return \Amasty\Blog\Api\Data\PostInterface
     */
    public function getById(int $postId): PostInterface;

    /**
     * @param string|null $urlKey
     *
     * @return \Amasty\Blog\Api\Data\PostInterface
     */
    public function getByUrlKey(?string $urlKey): PostInterface;

    /**
     * @param string|null $urlKey
     * @param int|null $storeId
     *
     * @return \Amasty\Blog\Api\Data\PostInterface
     */
    public function getByUrlKeyAndStoreId(?string $urlKey, ?int $storeId = Store::DEFAULT_STORE_ID): PostInterface;

    /**
     * @param string $urlKey
     *
     * @return \Amasty\Blog\Api\Data\PostInterface
     */
    public function getByUrlKeyWithAllStatuses(string $urlKey): PostInterface;

    /**
     * @return \Amasty\Blog\Api\Data\PostInterface
     */
    public function getPost(): PostInterface;

    /**
     * @param \Amasty\Blog\Api\Data\PostInterface $post
     *
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(PostInterface $post): bool;

    /**
     * @param int $postId
     *
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById(int $postId): bool;

    /**
     * @param int $tagId
     *
     * @return Collection
     */
    public function getTaggedPosts(int $tagId): Collection;

    /**
     * @return Collection
     */
    public function getPostCollection(): Collection;

    /**
     * @param int $page
     *
     * @return Collection
     */
    public function getPostsByPage(int $page): Collection;

    /**
     * @return Collection
     * @throws NoSuchEntityException
     */
    public function getRecentPosts(): Collection;

    /**
     * @param int|null $storeId
     *
     * @return Collection
     */
    public function getActivePosts(?int $storeId = null): Collection;

    /**
     * @param int|null $storeId
     *
     * @return Collection
     * @throws NoSuchEntityException
     */
    public function getFeaturedPosts(?int $storeId = null): Collection;

    /**
     * @param int|null $postId
     * @param int $storeId
     * @param bool $isAddDefaultStore
     *
     * @return DataObject
     */
    public function getByIdAndStore(?int $postId, int $storeId = 0, bool $isAddDefaultStore = true): DataObject;

    /**
     * @param SearchCriteriaInterface $searchCriteria
     *
     * @throws NoSuchEntityException
     * @return \Amasty\Blog\Api\Data\PostSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): PostSearchResultsInterface;
}
