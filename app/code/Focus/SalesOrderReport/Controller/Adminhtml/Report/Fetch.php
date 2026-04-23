<?php

declare(strict_types=1);

namespace Focus\SalesOrderReport\Controller\Adminhtml\Report;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Focus\SalesOrderReport\Model\ReportFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Controller\ResultFactory;
use Magento\User\Model\UserFactory;

class Fetch extends Action
{
    /**
     * @var ReportFactory
     */
    private $reportFactory;

    /**
     * @var UserFactory
     */
    private $userFactory;

    /**
     * @param Context $context
     * @param ReportFactory $reportFactory
     * @param UserFactory $userFactory
     */
    public function __construct(
        Context       $context,
        ReportFactory $reportFactory,
        UserFactory   $userFactory
    ) {
        $this->reportFactory = $reportFactory;
        $this->userFactory = $userFactory;
        parent::__construct($context);
    }

    /**
     * @return ResultInterface
     */
    public function execute(): ResultInterface
    {
        try {
            $today = (new \DateTime())->format('Y-m-d');

            $reports = $this->reportFactory->create()
                ->getCollection()
                ->addFieldToFilter('created_at', ['like' => $today . '%'])
                ->getItems();

            $reportData = [];
            foreach ($reports as $report) {
                $user = $this->userFactory->create()->load($report->getUserId());
                $reportData[] = [
                    'entity_id' => $report->getId(),
                    'url' => $this->getUrl('salesorderreport/report/download', ['file' => basename($report->getFilePath())]),
                    'report_type' => $report->getReportType(),
                    'report_from_to_date' => $report->getReportFromToDate(),
                    'created_at' => $report->getCreatedAt(),
                    'user_name' => $user->getUsername() // Adding the username to the response
                ];
            }

            return $this->jsonResponse(['success' => true, 'data' => $reportData]);
        } catch (\Exception $e) {
            return $this->jsonResponse(['success' => false, 'message' => __('An error occurred. Please try again.')]);
        }
    }

    /**
     * @param array $data
     * @return ResultInterface
     */
    private function jsonResponse(array $data): ResultInterface
    {
        $result = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $result->setData($data);
        return $result;
    }
}
