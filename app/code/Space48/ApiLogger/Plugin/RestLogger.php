<?php

namespace Space48\ApiLogger\Plugin;

use \Space48\ApiLogger\Model\Logger;

class RestLogger
{
    private $logger;

    public function __construct(Logger $logger)
    {
        $this->logger = $logger;
    }

    public function beforeDispatch(
        \Magento\Webapi\Controller\Rest $subject,
        \Magento\Framework\App\RequestInterface $request
    ) {

        $path = $request->getPathInfo();
        if ($path != '/rest/V1/integration/admin/token') {
            $json = file_get_contents('php://input');
            $this->logger->info("[S48_APILOGGER] hitting " . $path);
            $this->logger->info("[S48_APILOGGER] with the payload: " . $json);
            $this->logger->info("=======================================================");
        }
    }
}
