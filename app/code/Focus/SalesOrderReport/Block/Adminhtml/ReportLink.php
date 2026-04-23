<?php

declare(strict_types=1);

namespace Focus\SalesOrderReport\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Focus\SalesOrderReport\Model\ResourceModel\Report\CollectionFactory;
use Magento\User\Model\UserFactory;

/**
 * @class ReportLink
 */
class ReportLink extends Template
{
    /**
     * @var
     */
    private $reportFactory;
    /**
     * @var UserFactory
     */
    private $userFactory;
    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * @param Context $context
     * @param CollectionFactory $collectionFactory
     * @param UserFactory $userFactory
     * @param array $data
     */
    public function __construct(
        Context           $context,
        CollectionFactory $collectionFactory,
        UserFactory       $userFactory,
        array             $data = []
    )
    {
        $this->userFactory = $userFactory;
        $this->collectionFactory = $collectionFactory;
        parent::__construct($context, $data);
    }

    /**
     * Retrieve the URL for downloading the report
     *
     * @param string $fileName
     * @return string
     */
    public function getDownloadUrl(string $fileName): string
    {
        return $this->getUrl('salesorderreport/report/download', ['file' => $fileName]);
    }

    /**
     * Retrieve report details
     *
     * @return array
     */
    public function getReports(): array
    {
        $today = (new \DateTime())->format('Y-m-d');
        $collection = $this->collectionFactory->create()
            ->addFieldToFilter('created_at', ['like' => $today . '%']);

        $reportData = [];
        foreach ($collection as $report) {
            $userId = (int) $report->getData('user_id');
            $userName = $this->getUserNameById($userId);
            $reportData[] = array_merge($report->getData(), ['user_name' => $userName]);
        }

        return $reportData;
    }

    /**
     * Retrieve the username based on user_id
     *
     * @param int $userId
     * @return string|null
     */
    public function getUserNameById(int $userId): ?string
    {
        $user = $this->userFactory->create()->load($userId);
        return $user->getUsername();
    }
}
