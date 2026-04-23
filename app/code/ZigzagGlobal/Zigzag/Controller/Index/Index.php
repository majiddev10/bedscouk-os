<?php

namespace ZigzagGlobal\Zigzag\Controller\Index;

use Magento\Framework\App\Action\Context;
use ZigzagGlobal\Zigzag\Helper\Data;
use ZigzagGlobal\Zigzag\Logger\Logger;

class Index extends \Magento\Framework\App\Action\Action
{

    // private $_scopeConfig;
    private $_objectmanager;
    private $_helper;
    protected $_logger;

    /**
     * @param \Magento\Framework\App\Action\Context $context
     * @param ZigzagGlobal\Zigzag\Logger\Logger $logger
     * @param ZigzagGlobal\Zigzag\Helper\Data $helper
     */

    public function __construct(
        Context $context,
        Logger $logger,
        Data $helper
    ) {
        parent::__construct($context);
        $this->_objectmanager = \Magento\Framework\App\ObjectManager::getInstance();
        $this->_helper = $helper;
        $this->_logger = $logger;
        if ($this->getRequest() && $this->getRequest()->isPost()) {
            $formKey = $this->_objectmanager->get('\Magento\Framework\Data\Form\FormKey')->getFormKey();
            $this->getRequest()->setParam('form_key', $formKey);
        }

    }

    public function execute()
    {
        $data = $this->getRequest()->getParams();
        $this->_logger->info($data['from']);
        $this->_logger->info("send missing orders hit for date range:  ", array('array ', $data));
        $this->sendOrdersByDateAction($data);
    }

    public function sendOrdersByDateAction($data)
    {
        if ($this->_helper->checkEnable()) {
            if (isset($data['from']) && isset($data['to'])) {
                $this->_helper->sendPreviousOrders($data['from'], $data['to']);
            } else {
                $this->_helper->sendPreviousOrders();
            }
        } else {
            return;
        }

        return 0;
    }
}
