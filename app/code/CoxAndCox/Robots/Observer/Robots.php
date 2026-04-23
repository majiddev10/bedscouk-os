<?php

namespace CoxAndCox\Robots\Observer;

use CoxAndCox\Robots\Helper\Config;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Element\Template\Context;

class Robots implements ObserverInterface
{
    /**
     * @var Context
     */
    protected Context $context;
    /**
     * @var Config
     */
    protected Config $config;
    /**
     * @var RequestInterface
     */
    protected RequestInterface $request;

    /**
     * @param Context $context
     * @param Config $config
     */
    public function __construct(
        Context $context,
        Config $config
    ) {
        $this->context = $context;
        $this->config = $config;
        $this->request = $context->getRequest();
    }

    /**
     * Add NOINDEX robots to some pages
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        if ($this->config->isEnabled()
            && ($uri = $this->request->getUriString())
            && ($robotsNoindexUrls = $this->config->getRobotsNoindexUrls())) {
            foreach ($robotsNoindexUrls as $urlPattern) {
                if (strpos($uri, $urlPattern) !== false) {
                    $response = $observer->getResponse();
                    $body = $response->getBody();
                    if ($this->isDoctype($body)) {
                        $this->replaceRobots($body, 'NOINDEX');
                        $response->setBody($body);
                    }
                    break;
                }
            }
        }
    }

    /**
     * @param string $body
     * @param string $robots
     * @return void
     */
    public function replaceRobots(string &$body, string $robots)
    {
        $pattern = '/<meta name="robots" content="(.*?)"\\/>/ims';
        $replacement = '<meta name="robots" content="' . $robots . '"/>';
        $body = preg_replace($pattern, $replacement, $body, 1);
    }

    /**
     * @param string $body
     * @return bool
     */
    public function isDoctype(string &$body): bool
    {
        $doctypeCode = ['<!doctype html', '<html'];
        foreach ($doctypeCode as $doctype) {
            if (stripos(trim($body), $doctype) === 0) {

                return true;
            }
        }

        return false;
    }
}
