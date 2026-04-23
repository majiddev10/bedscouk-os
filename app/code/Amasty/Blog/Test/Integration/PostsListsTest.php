<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Test\Integration;

use Amasty\Blog\Block\Content\Lists;
use Magento\Framework\ObjectManagerInterface;
use Magento\Framework\View\LayoutInterface;
use Magento\TestFramework\Helper\Bootstrap;
use Magento\TestFramework\TestCase\AbstractController;

class PostsListsTest extends AbstractController
{
    /**
     * @var LayoutInterface
     */
    private $layout;

    protected function setUp(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        $this->layout = $objectManager->get(LayoutInterface::class);
    }

    /**
     *
     * @magentoDataFixture Amasty_Blog::Test/Integration/_files/posts_in_multistore.php
     */
    public function testGetCollectionForMultistore(): void
    {
        $block = $this->layout->createBlock(Lists::class);
        $postTitles = [];
        foreach ($block->getCollection() as $post) {
            $postTitles[] = $post->getTitle();
        }

        //DefaultStore status = Published, no additional settings for current store.
        $this->assertTrue(in_array('post1', $postTitles));

        //DefaultStore status = Disabled, CurrentStore status = Published.
        $this->assertTrue(in_array('post2', $postTitles));

        //DefaultStore status = Published, CurrentStore status = Disabled.
        $this->assertFalse(in_array('post3', $postTitles));

        //DefaultStore status = Disabled, no additional settings for current store.
        $this->assertFalse(in_array('post4', $postTitles));
    }
}
