<?php
/**
 * ZigZag Logger Handler
 *
 * @category    ZigzagGlobal
 * @package     ZigzagGlobal_Zigzag
 * @author      ZigzagGlobal Magento Team
 */
namespace ZigzagGlobal\Zigzag\Logger;

// use Monolog\Logger;

class Handler extends \Magento\Framework\Logger\Handler\Base
{
    /**
     * Logging level
     * @var int
     */
    protected $loggerType = Logger::INFO;

    /**
     * File name
     * @var string
     */
    protected $fileName = '/var/log/zigzag.log';
}
