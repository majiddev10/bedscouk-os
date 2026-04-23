<?php

namespace Awin\AdvertiserTracking\Model;

use Psr\Log\LoggerInterface;
use Laminas\Http\Client\Adapter\AdapterInterface;
use \Magento\Framework\HTTP\Client\Curl;

class S2sRequestHandler{
    protected $_curl;
    protected $_scopeConfig;
    protected $logger;

    public function __construct(
        \Magento\Framework\HTTP\Client\Curl $curl, 
        LoggerInterface $logger)
    {
        $this->_curl = $curl;
        $this->logger = $logger;
    }

    public function execute(string $url){

        try {
            $this->sendRequest($url);
        } catch (\Exception $e) {
            $this->logger->error("S2S request (" . $url . ") failed: " . $e->getMessage());
        }  
    }

    public function sendRequest($url){    
        $this->_curl->get($url);
    }
}
