<?php

declare(strict_types=1);

namespace FocusHyva\QuickCart\Controller\Cart;

use Magento\Checkout\Helper\Cart as CartHelper;
use Magento\Checkout\Model\Cart as CartModel;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Data\Form\FormKey\Validator;
use Magento\Quote\Api\CartRepositoryInterface;
use Psr\Log\LoggerInterface;

class Coupon implements HttpPostActionInterface
{
    public function __construct(
        private readonly RequestInterface $request,
        private readonly JsonFactory $jsonFactory,
        private readonly Validator $formKeyValidator,
        private readonly CartModel $cart,
        private readonly CartRepositoryInterface $quoteRepository,
        private readonly LoggerInterface $logger,
    ) {}

    public function execute(): ResultInterface
    {
        $result = $this->jsonFactory->create();

        if (!$this->formKeyValidator->validate($this->request)) {
            return $result->setData(['success' => false, 'message' => __('Invalid form key.')]);
        }

        $remove     = (int) $this->request->getParam('remove', 0);
        $couponCode = $remove === 1 ? '' : trim((string) $this->request->getParam('coupon_code', ''));
        $codeLength = strlen($couponCode);

        $cartQuote    = $this->cart->getQuote();
        $oldCouponCode = (string) ($cartQuote->getCouponCode() ?? '');

        if (!$codeLength && !strlen($oldCouponCode)) {
            return $result->setData(['success' => false, 'message' => __('No coupon code provided.')]);
        }

        try {
            $isCodeLengthValid = $codeLength && $codeLength <= CartHelper::COUPON_CODE_MAX_LENGTH;

            if ($cartQuote->getItemsCount()) {
                $cartQuote->getShippingAddress()->setCollectShippingRates(true);
                $cartQuote->setCouponCode($isCodeLengthValid ? $couponCode : '')->collectTotals();
                $this->quoteRepository->save($cartQuote);
            }

            if ($codeLength) {
                // Verify the coupon was actually applied — if getCouponCode() matches, it's valid.
                if ($isCodeLengthValid && $couponCode === $cartQuote->getCouponCode()) {
                    return $result->setData([
                        'success' => true,
                        'message' => __('You used coupon code "%1".', $couponCode),
                    ]);
                }
                return $result->setData([
                    'success' => false,
                    'message' => __('The coupon code "%1" is not valid.', $couponCode),
                ]);
            }

            // remove === 1
            return $result->setData([
                'success' => true,
                'message' => __('You canceled the coupon code.'),
            ]);
        } catch (\Magento\Framework\Exception\LocalizedException $e) {
            return $result->setData(['success' => false, 'message' => $e->getMessage()]);
        } catch (\Exception $e) {
            $this->logger->critical('FocusHyva_QuickCart Coupon error: ' . $e->getMessage());
            return $result->setData(['success' => false, 'message' => __('We cannot apply the coupon code.')]);
        }
    }
}
