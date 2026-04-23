<?php

declare(strict_types=1);

/**
 * @author Amasty Team
 * @copyright Copyright (c) Amasty (https://www.amasty.com)
 * @package Blog Pro for Magento 2
 */

namespace Amasty\Blog\Plugin\ShopbySeo\Model\UrlParser\Uri\IsAllowed;

use Amasty\Blog\Model\ConfigProvider;
use Amasty\ShopbySeo\Model\UrlParser\Url\IsAllowed;
use Magento\Store\Model\StoreManagerInterface;

class SkipBlogRoute
{
    /**
     * @var ConfigProvider
     */
    private $configProvider;

    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    public function __construct(
        ConfigProvider $configProvider,
        StoreManagerInterface $storeManager
    ) {
        $this->configProvider = $configProvider;
        $this->storeManager = $storeManager;
    }

    public function afterExecute(IsAllowed $subject, bool $result, string $identifier): bool
    {
        if ($result
            && strpos($identifier, $this->configProvider->getSeoRoute($this->storeManager->getStore()) . '/') === 0
        ) {
            return false;
        }

        return $result;
    }
}
