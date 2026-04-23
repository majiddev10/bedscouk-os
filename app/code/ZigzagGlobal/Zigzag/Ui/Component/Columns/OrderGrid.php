<?php
/**
 * ZigZag Order Column
 *
 * @category    ZigzagGlobal
 * @package     ZigzagGlobal_Zigzag
 * @author      ZigzagGlobal Magento Team
 */
namespace ZigzagGlobal\Zigzag\Ui\Component\Columns;

use Magento\Customer\Api\GroupRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Sales\Model\Order;
use Magento\Ui\Component\Listing\Columns\Column;
use ZigzagGlobal\Zigzag\Logger\Logger;

/**
 * Class CustomerGroup
 */
class OrderGrid extends Column
{
    /**
     * @var GroupRepositoryInterface
     */
    protected $groupRepository;
    protected $_logger;

    /**
     * Constructor
     *
     * @param ContextInterface $context
     * @param GroupRepositoryInterface $groupRepository
     * @param UiComponentFactory $uiComponentFactory
     * @param array $components
     * @param array $data
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        Order $groupRepository,
        Logger $logger,
        array $components = [],
        array $data = []
    ) {
        $this->groupRepository = $groupRepository;
        $this->_logger = $logger;

        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * Prepare Data Source
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            foreach ($dataSource['data']['items'] as &$item) {
                $order = $this->groupRepository->loadByIncrementId($item["increment_id"]);
                try {
                    $item[$this->getData('name')] = $order->getZigzagReturnKey();
                } catch (NoSuchEntityException $exception) {
                    $item[$this->getData('name')] = __('Group was removed');
                } catch (\Exception $exception) {
                    $item[$this->getData('name')] = 'ex';
                }
            }
        }

        return $dataSource;
    }
}
