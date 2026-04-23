<?php
declare(strict_types=1);

namespace Focus\SalesOrderReport\Cron;

use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;
use Focus\SalesOrderReport\Model\ResourceModel\Report\CollectionFactory as ReportCollectionFactory;
use Focus\SalesOrderReport\Logger\CustomLogger;

/**
 * @class CleanCsvDir
 */
class CleanCsvDir
{
    /**
     * @var Filesystem
     */
    protected $filesystem;
    /**
     * @var ReportCollectionFactory
     */
    protected $reportCollectionFactory;
    /**
     * @var CustomLogger
     */
    protected $logger;

    /**
     * @param Filesystem $filesystem
     * @param ReportCollectionFactory $reportCollectionFactory
     * @param CustomLogger $logger
     */
    public function __construct(
        Filesystem              $filesystem,
        ReportCollectionFactory $reportCollectionFactory,
        CustomLogger            $logger
    )
    {
        $this->filesystem = $filesystem;
        $this->reportCollectionFactory = $reportCollectionFactory;
        $this->logger = $logger;
    }

    /**
     * @return void
     */
    public function execute(): void
    {
        try {
            $today = (new \DateTime())->format('Y-m-d');

            /** Get the collection of today's reports */
            $reportCollection = $this->reportCollectionFactory->create();
            $reportCollection->addFieldToFilter('created_at', ['gteq' => $today . ' 00:00:00']);
            $reportCollection->addFieldToFilter('created_at', ['lteq' => $today . ' 23:59:59']);

            /** Directory root where the reports are saved  */
            $mediaDir = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA)->getAbsolutePath();
            $csvDir = $mediaDir . 'csv/' . $today;

            /** Delete files and remove records */
            foreach ($reportCollection as $report) {
                $filePath = $csvDir . '/' . basename($report->getFilePath());
                if (file_exists($filePath)) {
                    unlink($filePath);
                    $this->logger->info("Deleted file: " . $filePath);
                } else {
                    $this->logger->warning("File not found: " . $filePath);
                }
                $report->delete();
                /** Remove the record from the database */
                $this->logger->info("Deleted report record with ID: " . $report->getId());
            }

            /** Delete the directory if it is empty */
            if (is_dir($csvDir) && count(glob("$csvDir/*")) === 0) {
                rmdir($csvDir);
                $this->logger->info("Deleted empty directory: " . $csvDir);
            }

        } catch (\Exception $e) {
            $this->logger->error("Error in CleanCsvDir cron: " . $e->getMessage());
            $this->logger->error($e->getTraceAsString());
        }
    }
}
