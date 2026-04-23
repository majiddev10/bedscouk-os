<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface CommentSearchResultsInterface extends SearchResultsInterface
{
    /**
     * @return \Amasty\Blog\Api\Data\CommentInterface[]
     */
    public function getItems();

    /**
     * @param \Amasty\Blog\Api\Data\CommentInterface[] $items
     *
     * @return $this
     */
    public function setItems(array $items);
}
