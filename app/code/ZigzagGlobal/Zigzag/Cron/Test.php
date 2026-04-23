<?php

namespace ZigzagGlobal\Zigzag\Cron;
use ZigzagGlobal\Zigzag\Helper\Data;
use ZigzagGlobal\Zigzag\Logger\Logger;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\Config\ConfigResource\ConfigInterface;
use Magento\Store\Model\ScopeInterface;
class Test
{
    private $_helper;
    protected $_logger;
    protected $_configInterface;
    protected $_scopeInterface;

    /**
     * @param ZigzagGlobal\Zigzag\Logger\Logger $logger
     * @param ZigzagGlobal\Zigzag\Helper\Data $helper
     */
    public function __construct(
        ScopeConfigInterface $scopeInterface,
        ConfigInterface $configInterface,
        Logger $logger,
        Data $helper
    ) {
        $this->_configInterface = $configInterface;
        $this->_scopeConfig = $scopeInterface;
        $this->_helper = $helper;
        $this->_logger = $logger;
    }
	public function execute()
	{
        if ($this->_helper->checkEnable()) {
            $this->_logger->info("send missing orders hit for date range:  ");
        
            $no_of_days = $this->_scopeConfig->getValue('zigzagglobal/cron_job_group/zigzagglobal_zigzag_cron_job_days', ScopeInterface::SCOPE_STORE);
            $to=strtotime("today");
            $from=strtotime("today");
            $from=strtotime("-".$no_of_days." Days");
            $from = date("Y-m-d", $from);
            $to = date("Y-m-d", $to);
            $this->_logger->info("send missing orders hit from date:  ",  array('array ', $from) );
            $this->_logger->info("send missing orders hit to date:  ",  array('array ', $to) );
            $this->_logger->info("number od days saved :",array('array ', $no_of_days) );
            $this->_helper->sendPreviousOrders($from,$to);
        } else {    
            return;
        }
        return 0;
    }
}
