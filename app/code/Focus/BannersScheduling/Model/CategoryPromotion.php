<?php

declare(strict_types=1);

namespace Focus\BannersScheduling\Model;

use Exception;
use Focus\BannersScheduling\Helper\Adminhtml\Data;
use Magento\Cms\Model\BlockFactory;

/**
 * @CategoryPromotion
 */
class CategoryPromotion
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
    public function setCategoryPromotionBlockContent()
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

                    $textToDisplay = $this->helper->getTodaysTextToDisplay();

                    $getCategoryPromotionBlock = $this->blockFactory->create()->load(
                        'category-promotion',
                        'identifier');

                    $updatedContent = <<<HTML
<style>
    .category-sub-banner-content {
        position: relative;
        width: 100vw;
        left: 50%;
        transform: translateX(-50%);
        background: url("https://beds.co.uk/media/wysiwyg/sale/category-charcoal.png");
        background-size: cover;
        background-repeat: no-repeat;
        padding: 14px 0;
    }

    .category-sub-banner-inner {
        max-width: 1400px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 3rem;
    }

    .category-box-info.left-box sup {
        color: #FFF;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 22.19px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: 0.427px;
        top: 20%;
        position: absolute;
        text-transform: uppercase;
    }

    li.semi-bold {
        margin: 0;
    }

    .category-box-info.left-box ul {
        list-style: none;
        display: flex;
        padding: 0 0 0 70px;
        margin: 0;
        align-items: end;
    }

    .category-box-info.left-box ul .blod-text {
        color: #FFF;
        text-align: center;
        font-family: "TT Norms Pro" !important;
        font-size: 126.185px;
        font-style: normal;
        font-weight: 700;
        line-height: 0.8;
        letter-spacing: -0.514px;
        margin: 0;
    }

    .category-box-info.left-box ul .semi-bold span {
        color: #FFF;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 64.562px;
        font-style: normal;
        font-weight: 700;
        line-height: 0.75;
        letter-spacing: 0.257px;
        display: block;
    }

    .category-box-info.left-box ul .semi-bold p {
        color: #FFF;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 25.711px;
        font-style: normal;
        font-weight: 700;
        line-height: normal;
        letter-spacing: 0.257px;
        text-transform: uppercase;
    }

    .category-box-info.center-box h4 {
        color: #FFF;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 38px;
        font-style: normal;
        font-weight: 700;
        line-height: 40px;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .category-box-info.left-box {
        display: flex;
        position: relative;
    }

    .category-sub-banner-inner {
        padding-inline: 1rem;
    }

    .timer-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding-top: 1rem;
    }

    .coupen-code {
        border-radius: 50px;
        background: #D35F3F;
        padding: 0.344rem 1.518rem;
    }

    .coupen-code span {
        display: inline-block;
    }

    .coupen-code span span {
        color: #FFF;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 22px;
        font-style: normal;
        font-weight: 500;
        line-height: 1.5;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .coupen-code span b {
        color: #FFF;
        font-family: "Gill Sans Nova";
        font-size: 22px;
        font-style: normal;
        font-weight: 700;
        line-height: 1.5;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .timer-counter {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .timer-counter div span {
        color: #F28F66;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 10.039px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: 1.255px;
        text-transform: uppercase;
        display: block;
    }

    .timer-counter div ul {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
        margin: 0;
        padding: 0;
    }

    .timer-counter div ul li {
        display: flex;
        width: 28.861px;
        height: 32.626px;
        flex-direction: column;
        justify-content: center;
        flex-shrink: 0;
        color: #AA354B;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 27.607px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: 0.627px;
        background: #fff;
        border-radius: 4px;
        position: relative;
        perspective: 1000px;
        overflow: hidden;
    }

    .category-box-info.center-box .coupen-code {
        display: none;
    }

    @media screen and (max-width: 1200px) {

        .category-box-info.left-box sup {
            font-size: 19px;
        }
        .category-box-info.left-box ul .blod-text {
            font-size: 90px;
        }
        .category-box-info.left-box ul .semi-bold span {
            font-size: 43px;
        }
        .category-box-info.center-box h4 {
            font-size: 22px;
            line-height: 30px;
        }
        .coupen-code span span,
        .coupen-code span b {
            font-size: 16px;
        }

        .timer-counter div ul li {
            font-size: 22px;
        }
    }

    @media screen and (max-width: 1024px) {

    .category-box-info.right-box {
        display: none;
    }

    .category-box-info.center-box .coupen-code {
        display: block;
        text-align: center;
        width: fit-content;
        margin: 0.75rem auto 0;
    }

    .category-sub-banner-inner {
        justify-content: space-evenly;
    }

    }
    @media screen and (max-width: 494px) {
        .category-box-info.left-box sup {
            font-size: 10px;
        }
        .category-box-info.left-box ul .blod-text {
            font-size: 70px;
        }
        .category-box-info.left-box ul .semi-bold span {
            font-size: 26px;
        }
        .category-box-info.left-box ul .semi-bold p {
            font-size: 20px;
        }
        .category-box-info.center-box h4 {
            font-size: 18px;
            line-height: 25px;
        }
        .coupen-code span span,
        .coupen-code span b {
            font-size: 16px;
        }

        .timer-counter div ul li {
            font-size: 22px;
        }
        .category-box-info.left-box ul {
            padding: 0 0 0 35px;
        }
        .category-box-info.left-box sup {
            top: 20%;
        }
    </style>
    <div class="category-sub-banner-content">
        <div class="category-sub-banner-inner">
            <div class="category-box-info left-box">
                <sup>up to</sup>
                <ul>
                    <li class="blod-text">50</li>
                    <li class="semi-bold">
                        <span>%</span>
                        <p>off</p>
                    </li>
                </ul>
            </div>
            <div class="category-box-info center-box">
                <h4>+ EXTRA {$couponPercentage}% OFF</h4>
                <h4>EVERYTHING {$textToDisplay}</h4>
                <div class="coupen-code">
                    <span> <span>use code :</span> <b>{$configCouponCode}</b></span>
                 </div>
            </div>
            <div class="category-box-info right-box">
                <div class="timer-box">
                    <div class="coupen-code">
                        <span> <span>use code :</span> <b>{$configCouponCode}</b></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
HTML;

                    if ($getCategoryPromotionBlock->getContent() != $updatedContent) {
                        $getCategoryPromotionBlock->setContent($updatedContent)->save();
                    }
                }
            }
        }
    }
}
