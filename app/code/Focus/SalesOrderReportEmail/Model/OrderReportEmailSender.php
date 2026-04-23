<?php

declare(strict_types=1);

namespace Focus\SalesOrderReportEmail\Model;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\MailException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\StoreManagerInterface;
use Focus\SalesOrderReportEmail\Helper\Data as SalesOrderReportEmailHelper;
use Magento\Framework\App\Area;

/**
 * @OrderReportEmailSender
 */
class OrderReportEmailSender
{
    /**
     * @var TransportBuilder
     */
    private TransportBuilder $transportBuilder;

    /**
     * @var SalesOrderReportEmailHelper
     */
    private SalesOrderReportEmailHelper $salesOrderReportEmailHelper;

    /**
     * @var StoreManagerInterface
     */
    private StoreManagerInterface $storeManager;

    /**
     * @var StateInterface
     */
    private StateInterface $state;

    /**
     * @param TransportBuilder $transportBuilder
     * @param SalesOrderReportEmailHelper $salesOrderReportEmailHelper
     * @param StoreManagerInterface $storeManager
     * @param StateInterface $state
     */
    public function __construct(
        TransportBuilder            $transportBuilder,
        SalesOrderReportEmailHelper $salesOrderReportEmailHelper,
        StoreManagerInterface       $storeManager,
        StateInterface              $state,
    )
    {
        $this->transportBuilder = $transportBuilder;
        $this->salesOrderReportEmailHelper = $salesOrderReportEmailHelper;
        $this->storeManager = $storeManager;
        $this->state = $state;
    }

    /**
     * @throws NoSuchEntityException
     * @throws MailException
     * @throws LocalizedException
     */
    public function send(array $categoryTotals, string $date, string $day): void
    {
        $recipients = array_map('trim', explode(',', (string)$this->salesOrderReportEmailHelper->getGeneralConfig('email')));
        $bccEmails = array_map('trim', explode(',', (string)$this->salesOrderReportEmailHelper->getGeneralConfig('bcc_email')));
        $senderEmail = array_map('trim', explode(',', (string)$this->salesOrderReportEmailHelper->getGeneralConfig('sender_email')));

        $html = '';
        foreach ($categoryTotals as $name => $total) {
            $html .= '<tr><td>' . htmlspecialchars($name) . '</td><td align="right">' . number_format($total, 2) . '</td></tr>';
        }
        $html .= '<tr><td><strong>Grand Total</strong></td><td align="right"><strong>' . number_format(array_sum($categoryTotals), 2) . '</strong></td></tr>';

        $vars = [
            'category_rows' => $html,
            'date' => $date,
            'day' => $day,
        ];

        $this->state->suspend();
        $transport = $this->transportBuilder
            ->setTemplateIdentifier('daily_sales_order_report')
            ->setTemplateOptions([
                'area' => Area::AREA_FRONTEND,
                'store' => $this->storeManager->getStore()->getId()
            ])
            ->setTemplateVars($vars)
            ->setFromByScope([
                'email' => $senderEmail,
                'name' => 'Beds.co.uk'
            ])
            ->addTo($recipients)
            ->addBcc($bccEmails)
            ->getTransport();
        $transport->sendMessage();
        $this->state->resume();
    }
}
