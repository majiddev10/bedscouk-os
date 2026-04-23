<?php

declare(strict_types=1);

namespace Focus\CategorySorting\Controller\Adminhtml\Index;

use Magento\Backend\App\Action;
use Magento\Backend\Model\View\Result\Page;
use Magento\Framework\Controller\ResultFactory;

/**
 * @CategorySorting
 */
class CategorySorting extends Action
{
    /**
     * @return Page
     */
    public function execute()
    {
        /** @var Page $resultPage */
        $resultPage = $this->resultFactory->create(ResultFactory::TYPE_PAGE);
        $resultPage->setActiveMenu('Focus_CategorySorting::category_sorting_form');
        $resultPage->getConfig()->getTitle()->prepend(__('Category Sorting Report'));

        return $resultPage;
    }

    /**
     * @return bool
     */
    protected function _isAllowed(): bool
    {
        return $this->_authorization->isAllowed('Focus_CategorySorting::category_sorting_form');
    }
}
