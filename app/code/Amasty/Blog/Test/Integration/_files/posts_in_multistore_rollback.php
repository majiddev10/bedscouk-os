<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

use Amasty\Blog\Api\PostRepositoryInterface;
use Magento\TestFramework\Helper\Bootstrap;

$postUrlKeys = ['post1', 'post2', 'post3', 'post4'];

$objectManager = Bootstrap::getObjectManager();
$postRepository = Bootstrap::getObjectManager()->get(PostRepositoryInterface::class);
foreach ($postUrlKeys as $postUrlKey) {
    $post = $postRepository->getByUrlKey($postUrlKey);
    if ($post->getId()) {
        $postRepository->delete($post);
    }
}
