<?php
declare(strict_types=1);
namespace Focus\OrderSubmitKSystem\Helper;

use Focus\OrderSubmitKSystem\Logger\Logger;;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Sales\Api\TransactionRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaBuilder;
class TransactionInfo
{
    /**
     * @var Logger
     */
    private $logger;

    /**
     * @var TransactionRepositoryInterface
     */
    private $transactionRepository;

    /**
     * @var SearchCriteriaBuilder
     */
    private $searchCriteriaBuilder;

    public function __construct(
        TransactionRepositoryInterface $transactionRepository,
        SearchCriteriaBuilder $searchCriteriaBuilder,
        Logger $logger
    ) {
        $this->transactionRepository = $transactionRepository;
        $this->searchCriteriaBuilder = $searchCriteriaBuilder;
        $this->logger = $logger;
    }

    /**
     * Retrieve transaction by order ID
     *
     * @param int $orderId
     * @return string|null
     */
    final public function getTransactionIdByOrderId(int $orderId): ?string
    {
        try {

            $searchCriteria = $this->searchCriteriaBuilder
                ->addFilter('order_id', $orderId)
                ->create();

            $transactionList = $this->transactionRepository->getList($searchCriteria);

            $transactions = $transactionList->getItems();

            if (!empty($transactions)) {

                $transaction = reset($transactions);
                return $transaction->getTxnId();
            }
        } catch (\Exception $exception) {
            $this->logger->critical($exception->getMessage());
        }

        return null;
    }
}
