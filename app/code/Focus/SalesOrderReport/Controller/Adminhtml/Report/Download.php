<?php

declare(strict_types=1);

namespace Focus\SalesOrderReport\Controller\Adminhtml\Report;

use Exception;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\ResponseInterface;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Filesystem;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Controller\ResultFactory;

/**
 * @class Download
 */
class Download extends Action
{
    /**
     * @var FileFactory
     */
    private $fileFactory;
    /**
     * @var Filesystem
     */
    private $filesystem;

    /**
     * @param Context $context
     * @param FileFactory $fileFactory
     * @param Filesystem $filesystem
     */
    public function __construct(
        Context     $context,
        FileFactory $fileFactory,
        Filesystem  $filesystem
    )
    {
        $this->fileFactory = $fileFactory;
        $this->filesystem = $filesystem;
        parent::__construct($context);
    }

    /**
     * @return ResponseInterface|ResultInterface
     * @throws Exception
     */
    public function execute(): ResultInterface|ResponseInterface
    {
        $fileName = $this->getRequest()->getParam('file');
        if (!$fileName) {
            return $this->jsonResponse(['success' => false, 'message' => __('File name is missing.')]);
        }
        try {
            $dateDir = (new \DateTime())->format('Y-m-d');
            $filePath = 'csv/' . $dateDir . '/' . $fileName;
            $absoluteFilePath = $this->filesystem->getDirectoryRead(DirectoryList::MEDIA)->getAbsolutePath($filePath);

            if (file_exists($absoluteFilePath)) {
                return $this->fileFactory->create(
                    $fileName,
                    ['type' => 'filename', 'value' => $absoluteFilePath, 'rm' => false],
                    DirectoryList::MEDIA
                );
            }
            $url = $this->getUrl('salesorderreport/report/download', ['file' => $fileName]);
            return $this->jsonResponse(['success' => true, 'url' => $url, 'message' => __('Report saved successfully.')]);

        } catch (LocalizedException $e) {
            return $this->jsonResponse(['success' => false, 'message' => $e->getMessage()]);
        } catch (\Exception $e) {
            return $this->jsonResponse(['success' => false, 'message' => __('An error occurred.')]);
        }
    }

    /**
     * @param array $data
     * @return ResultInterface
     */
    protected function jsonResponse(array $data): ResultInterface
    {
        $result = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $result->setData($data);
        return $result;
    }
}
