<?php

declare(strict_types=1);

namespace FocusHyva\QuickCart\Observer;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class RegisterModuleForHyvaConfig implements ObserverInterface
{
    public function __construct(private readonly ComponentRegistrar $componentRegistrar)
    {
    }

    public function execute(Observer $observer): void
    {
        $config = $observer->getData('config');
        $extensions = $config->getData('extensions') ?? [];

        $modulePath = $this->componentRegistrar->getPath(ComponentRegistrar::MODULE, 'FocusHyva_QuickCart');
        $baseDir = str_replace('\\', '/', BP);
        $relativePath = ltrim(str_replace($baseDir, '', str_replace('\\', '/', $modulePath)), '/');

        $extensions[] = ['src' => $relativePath];
        $config->setData('extensions', $extensions);
    }
}
