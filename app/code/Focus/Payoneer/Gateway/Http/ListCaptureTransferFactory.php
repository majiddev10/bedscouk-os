<?php

namespace Focus\Payoneer\Gateway\Http;

use Magento\Payment\Gateway\Data\PaymentDataObjectInterface;
use Focus\Payoneer\Gateway\Config\Config;

/**
 * Class ListCaptureTransferFactory
 *
 * Builds gateway transfer object
 */
class ListCaptureTransferFactory extends TransferFactory
{
    /**
     * @inheritDoc
     */
    protected function getApiUri(PaymentDataObjectInterface $payment)
    {
        $additionalInformation = $payment->getPayment()->getAdditionalInformation();
        $longId = $additionalInformation['longId'];

        return sprintf(
            Config::CAPTURE_END_POINT,
            $longId
        );
    }
}
