<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Model;

use Amasty\Blog\Api\Data\TagSearchResultsInterface;
use Magento\Framework\Api\SearchResults;

class TagSearchResults extends SearchResults implements TagSearchResultsInterface
{

}
