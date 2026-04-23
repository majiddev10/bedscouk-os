<?php
/**
 * ZigZag Save Config Event Observer
 *
 * @category    ZigzagGlobal
 * @package     ZigzagGlobal_Zigzag
 * @author      ZigzagGlobal Magento Team
 */
namespace ZigzagGlobal\Zigzag\Observer;

use Magento\Framework\App\Action\Context;
use Magento\Framework\App\Config\ConfigResource\ConfigInterface;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Event\Observer as EventObserver;
use Magento\Store\Model\ScopeInterface;
use ZigzagGlobal\Zigzag\Helper\Data;
use ZigzagGlobal\Zigzag\Logger\Logger;

class SendFirstTimeOrderFeed implements \Magento\Framework\Event\ObserverInterface
{

    protected $_order;
    protected $_registry;
    protected $_helper;
    protected $_scopeInterface;
    protected $_logger;
    protected $_configInterface;

    public function __construct(
        Context $context,
        ScopeConfigInterface $scopeInterface,
        ConfigInterface $configInterface,
        Data $helper,
        Logger $logger) {
        $this->_logger = $logger;
        $this->_helper = $helper;
        $this->_scopeConfig = $scopeInterface;
        $this->_configInterface = $configInterface;

    }

    public function execute(EventObserver $observer)
    {
        return $this->sendFirstTimeOrderFeed($observer);
    }
    /**
     * This function will be triggered
     * on admin_system_config_changed_section_zigzagglobal event
     * and then call helper function to put previous order data to zigzag
     * @param $observer
     */
    public function sendFirstTimeOrderFeed($observer)
    {
        $this->_helper->createLogs("config changed");

        $integration_flag = $this->_scopeConfig->getValue('zigzagglobal/zigzag_api_group/zigzagglobal_zigzag_check_first', ScopeInterface::SCOPE_STORE);
        $send_order_feed_flag = $this->_scopeConfig->getValue('zigzagglobal/orders_feed_group/zigzagglobal_send_order_feed_select', ScopeInterface::SCOPE_STORE);
        if ($integration_flag && $send_order_feed_flag && $this->_helper->checkEnable()) {
            $no_of_days = $this->_scopeConfig->getValue('zigzagglobal/orders_feed_group/zigzagglobal_zigzag_retailer_return_days', ScopeInterface::SCOPE_STORE);
            $this->_logger->info('no of days: ' . $no_of_days);
            $this->_helper->sendPreviousOrders($no_of_days);
            $this->_configInterface->saveConfig('zigzagglobal/zigzag_api_group/zigzagglobal_zigzag_check_first', 0, 'default', 0);

        }

    }

}
