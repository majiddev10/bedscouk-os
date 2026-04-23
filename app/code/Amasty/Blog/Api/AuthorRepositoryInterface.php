<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Api;

use Amasty\Blog\Api\Data\AuthorInterface;
use Amasty\Blog\Api\Data\AuthorSearchResultsInterface;
use Amasty\Blog\Model\ResourceModel\Author\Collection;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Store\Model\Store;

/**
 * @api
 */
interface AuthorRepositoryInterface
{
    /**
     * @param \Amasty\Blog\Api\Data\AuthorInterface $author
     *
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     */
    public function save(AuthorInterface $author): AuthorInterface;

    /**
     * @param int $authorId
     *
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $authorId): AuthorInterface;

    /**
     * @deprecared since version 2.7.0 Now url key can be configured by store view
     * @see \Amasty\Blog\Api\AuthorRepositoryInterface::getByUrlKeyAndStoreId
     * @param string|null $urlKey
     *
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     */
    public function getByUrlKey(?string $urlKey): AuthorInterface;

    /**
     * @param string|null $urlKey
     * @param int $storeId
     *
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     */
    public function getByUrlKeyAndStoreId(?string $urlKey, int $storeId = Store::DEFAULT_STORE_ID): AuthorInterface;

    /**
     * @param string $name
     *
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     */
    public function getByName(string $name): AuthorInterface;

    /**
     * @param \Amasty\Blog\Api\Data\AuthorInterface $author
     *
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(AuthorInterface $author): bool;

    /**
     * @param int $authorId
     *
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function deleteById(int $authorId): bool;

    /**
     * @param array $authors
     *
     * @return \Amasty\Blog\Model\ResourceModel\Author\Collection
     */
    public function getList(array $authors): Collection;

    /**
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     */
    public function getAuthorModel(): AuthorInterface;

    /**
     * @return \Amasty\Blog\Model\ResourceModel\Author\Collection
     */
    public function getAuthorCollection(): Collection;

    /**
     * @param string $name
     * @param string $facebookProfile
     * @param string $twitterProfile
     *
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     */
    public function createAuthor(string $name, string $facebookProfile, string $twitterProfile): AuthorInterface;

    /**
     * @param int $authorId
     * @param int|null $storeId
     * @param bool $isAddDefaultStore
     *
     * @return \Amasty\Blog\Api\Data\AuthorInterface
     */
    public function getByIdAndStore(int $authorId, ?int $storeId = 0, bool $isAddDefaultStore = true): AuthorInterface;

    /**
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     *
     * @return \Amasty\Blog\Api\Data\AuthorSearchResultsInterface
     * @throws \Magento\Framework\Exception\NoSuchEntityException
     */
    public function getAll(SearchCriteriaInterface $searchCriteria): AuthorSearchResultsInterface;
}
