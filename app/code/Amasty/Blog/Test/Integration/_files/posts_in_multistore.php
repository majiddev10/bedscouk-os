<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

use Amasty\Blog\Api\PostRepositoryInterface;
use Magento\TestFramework\Helper\Bootstrap;
use Magento\TestFramework\Workaround\Override\Fixture\Resolver;

Resolver::getInstance()->requireDataFixture('Magento/Store/_files/core_second_third_fixturestore.php');
$postData = [
    'title' => 'post1',
    'url_key' => 'post1',
    'status' => 2,
    'meta_robots' => 'index, follow'
];

$useDefaultData = ['status' => 0];
$postRepository = Bootstrap::getObjectManager()->get(PostRepositoryInterface::class);

$post1 = $postRepository->getPost();
$post1->addData($postData);
$postRepository->save($post1);

$postData['title'] = 'post2';
$postData['url_key'] = 'post2';
$post2 = $postRepository->getPost();
$post2->addData($postData);
$post2->setStatus(0);
$postRepository->save($post2);
$post2->setData('use_default', $useDefaultData);
$post2->setStatus(2);
$post2->setStoreId(1);
$postRepository->save($post2);

$postData['title'] = 'post3';
$postData['url_key'] = 'post3';
$post3 = $postRepository->getPost();
$post3->addData($postData);
$postRepository->save($post3);
$post3->setData('use_default', $useDefaultData);
$post3->setStatus(0);
$post3->setStoreId(1);
$postRepository->save($post3);

$postData['title'] = 'post4';
$postData['url_key'] = 'post4';
$post4 = $postRepository->getPost();
$post4->addData($postData);
$post4->setStatus(0);
$postRepository->save($post4);
