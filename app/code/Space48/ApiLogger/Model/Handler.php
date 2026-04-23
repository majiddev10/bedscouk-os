<?php

namespace Space48\ApiLogger\Model;

class Handler extends \Magento\Framework\Logger\Handler\Base
{
    protected $loggerType = Logger::INFO;
    protected $fileName = '/var/log/spacelogger.log';
}
