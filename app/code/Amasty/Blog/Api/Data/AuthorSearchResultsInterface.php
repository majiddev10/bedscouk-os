<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface AuthorSearchResultsInterface extends SearchResultsInterface
{
    /**
     * @return \Amasty\Blog\Api\Data\AuthorInterface[]
     */
    public function getItems();

    /**
     * @param \Amasty\Blog\Api\Data\AuthorInterface[] $items
     * @return \Amasty\Blog\Api\Data\AuthorSearchResultsInterface
     */
    public function setItems(array $items);
}
