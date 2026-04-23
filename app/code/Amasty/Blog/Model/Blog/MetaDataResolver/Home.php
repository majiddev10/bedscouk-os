<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Model\Blog\MetaDataResolver;

use Amasty\Blog\Model\Blog\MetaDataResolver;
use Amasty\Blog\Model\ConfigProvider;
use Amasty\Blog\Model\UrlResolver;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\View\Result\Page as ResultPage;

class Home
{
    /**
     * @var MetaDataResolver
     */
    private $resolver;

    /**
     * @var ConfigProvider
     */
    private $configProvider;

    /**
     * @var UrlResolver
     */
    private $urlResolver;

    /**
     * @var RequestInterface
     */
    private $request;

    public function __construct(
        MetaDataResolver $metaDataResolver,
        ConfigProvider $configProvider,
        UrlResolver $urlResolver,
        RequestInterface $request = null // TODO move to not optional
    ) {
        $this->resolver = $metaDataResolver;
        $this->configProvider = $configProvider;
        $this->urlResolver = $urlResolver;
        $this->request = $request ?? ObjectManager::getInstance()->get(RequestInterface::class);
    }

    public function resolve(ResultPage $resultPage): void
    {
        $this->resolver->preparePageMetadata(
            $resultPage,
            (string)$this->configProvider->getMetaTitle(),
            (string)$this->configProvider->getMetaTags(),
            (string)$this->configProvider->getMetaDescription(),
            $this->urlResolver->getBlogUrl((int)$this->request->getParam('p')),
            (string)$this->configProvider->getTitle(),
            $this->resolver->getMetaRobots()
        );
    }
}
