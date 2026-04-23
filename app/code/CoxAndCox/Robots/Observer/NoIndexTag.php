<?php declare(strict_types=1);

namespace CoxAndCox\Robots\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\App\Request\Http;
use Magento\Framework\View\Page\Config;

/**
 * NoIndexTag Observer Class
 */
class NoIndexTag implements  ObserverInterface
{
    protected Http $request;

    protected Config $layoutConfig;

    /**
     * @param Http $request
     * @param Config $layoutConfig
     */
    public function __construct(
        Http $request,
        Config $layoutConfig
    )
    {
        $this->request = $request;
        $this->layoutConfig = $layoutConfig;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
         $fullActionName = $observer->getFullActionName();

         if($fullActionName === 'checkout_index_index' || $fullActionName === 'catalogsearch_index_index')
         {
             $this->layoutConfig->setRobots('noindex');
         }
    }
}
