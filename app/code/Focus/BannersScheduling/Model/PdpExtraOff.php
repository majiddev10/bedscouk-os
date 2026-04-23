<?php

declare(strict_types=1);

namespace Focus\BannersScheduling\Model;

use Exception;
use Focus\BannersScheduling\Helper\Adminhtml\Data;
use Magento\Cms\Model\BlockFactory;

/**
 * @PdpExtraOff
 */
class PdpExtraOff
{
    /**
     * @var Data
     */
    private Data $helper;

    /**
     * @var BlockFactory
     */
    private BlockFactory $blockFactory;

    /**
     * @param Data $helper
     * @param BlockFactory $blockFactory
     */
    public function __construct(
        Data         $helper,
        BlockFactory $blockFactory
    )
    {
        $this->helper = $helper;
        $this->blockFactory = $blockFactory;
    }

    /**
     * @return void
     * @throws Exception
     */
    public function setPdpExtraOffBlockContent()
    {
        $moduleStatus = $this->helper->getStatus();
        if ($moduleStatus) {
            $configCouponCode = $this->helper->getTodaysCouponCode();

            if ($configCouponCode) {
                $couponCode = $this->helper->getPriceRules(strtolower($configCouponCode));

                if ($couponCode) {
                    $couponPercentage = $this->helper->getTodaysCouponPercentage();

                    if ($couponPercentage == '') {
                        throw new Exception("Coupon percentage cannot be null or empty.");
                    }

                    $getPdpExtraOffBlock = $this->blockFactory->create()->load(
                        'pdp-extra-off',
                        'identifier');

                    $updatedContent = <<<HTML
<div class="coupon-message">
Save {$couponPercentage}% with voucher {$configCouponCode} at checkout
</div>
        <style>
            .coupon-message {
                color: #067D62;
                border: 1px solid #e8e8e8;
                border-radius: 10px;
                padding: 6px;
                font-family: "Baskerville URW", "Baskerville URW", Georgia, "Times New Roman", Times, serif;
                margin: 5px
            }
        </style>
HTML;

                    if ($getPdpExtraOffBlock->getContent() != $updatedContent) {
                        $getPdpExtraOffBlock->setContent($updatedContent)->save();
                    }
                }
            }
        }

    }
}
