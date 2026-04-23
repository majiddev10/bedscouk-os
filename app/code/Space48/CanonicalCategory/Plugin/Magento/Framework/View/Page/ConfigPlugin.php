<?php

namespace Space48\CanonicalCategory\Plugin\Magento\Framework\View\Page;

use Magento\Framework\View\Page\Config;

class ConfigPlugin
{
    /**
     * @var \Magento\Framework\Registry
     */
    private $registry;
    /**
     * @var \Magento\Store\Model\StoreManagerInterface
     */
    private $storeManager;

    /**
     * ConfigPlugin constructor.
     * @param \Magento\Framework\Registry                $registry
     * @param \Magento\Store\Model\StoreManagerInterface $storeManager
     */
    public function __construct(
        \Magento\Framework\Registry $registry,
        \Magento\Store\Model\StoreManagerInterface $storeManager
    ) {
        $this->registry = $registry;
        $this->storeManager = $storeManager;
    }

    /**
     * @param Config      $subject
     * @param string      $url
     * @param string      $contentType
     * @param array       $properties
     * @param string|null $name
     * @return array
     */
    public function beforeAddRemotePageAsset($subject, $url, $contentType, array $properties = [], $name = null)
    {
        if ($this->isCanonical($contentType) && $this->getCurrentCategory() && $this->currentProductNotSet()) {
            $currentCategory = $this->getCurrentCategory();
            if ($currentCategory->getData('canonical_url')) {
                $url = $this->getBaseUrl() . preg_replace('/\s+/', '', $currentCategory->getData('canonical_url'));
            }
        }
        return [$url, $contentType, $properties, $name];
    }

    /**
     * @return string
     */
    private function getBaseUrl()
    {
        /** @var \Magento\Store\Model\Store $store */
        $store = $this->storeManager->getStore();

        return $store->getBaseUrl();
    }

    /**
     * @param $contentType
     * @return bool
     */
    private function isCanonical($contentType)
    {
        return $contentType === 'canonical';
    }

    /**
     * @return mixed
     */
    private function getCurrentCategory()
    {
        return $this->registry->registry('current_category');
    }

    /**
     * @return bool
     */
    private function currentProductNotSet()
    {
        return $this->registry->registry('current_product') === null;
    }
}
