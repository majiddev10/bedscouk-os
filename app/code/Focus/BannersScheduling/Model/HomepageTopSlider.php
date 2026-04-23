<?php

declare(strict_types=1);

namespace Focus\BannersScheduling\Model;

use Exception;
use Focus\BannersScheduling\Helper\Adminhtml\Data;
use Magento\Cms\Model\BlockFactory;

/**
 * @HomepageTopSlider
 */
class HomepageTopSlider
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
    public function setHomepageTopSliderBlockContent()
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

                    $getHomepageTopSlideBlock = $this->blockFactory->create()->load(
                        'homepage-top-slider-main',
                        'identifier');

                    $updatedContent = <<<HTML
<style>
  .widget.block.block-static-block {
    margin-bottom: 0 !important;
}
    .homepage-banner {
        position: relative;
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: start;
        padding-top: 3rem;
        padding-bottom: 2rem;
    }

    .homepage-banner-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .homepage-banner-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .homepage-banner-content {
        text-align: center;
        z-index: 1;
    }

    span.banner-subtitle {
        color: #FFF;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 26px;
        font-style: normal;
        font-weight: 600;
        line-height: normal;
        letter-spacing: 0.5px;
        text-transform: uppercase
    }

    .banner-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .banner-title span {
        color: #FFF;
        text-align: center;
        font-family: "TT Norms Pro" !important;
        font-size: 231.498px;
        font-style: normal;
        font-weight: 700;
        line-height: 0.85;
        letter-spacing: -5px;
    }

    .banner-title ul {
        list-style: none;
        padding: 0;
    }

    .banner-title ul li {
        color: #FFF;
        text-align: center;
        font-family: "TT Norms Pro";
        font-size: 116.854px;
        font-style: normal;
        font-weight: 700;
        line-height: 0.75;
        letter-spacing: 0.517px;
        text-transform: uppercase;
        margin: 0;
    }

    .banner-title ul p {
        color: #FFF;
        text-align: center;
        font-family: "TT Norms Pro";
        font-size: 51.674px;
        font-style: normal;
        font-weight: 700;
        line-height: 1;
        letter-spacing: 0.517px;
        text-transform: uppercase;
    }

    .banner-heading h4 {
        color: #FFF;
        text-align: center;
        font-family: "Gill Sans Nova";
        font-size: 40px;
        font-style: normal;
        font-weight: 700;
        line-height: 40px;
        letter-spacing: 0.5px;
    }

    .timer-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1rem;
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
        font-size: 28px;
        font-style: normal;
        font-weight: 500;
        line-height: 1.5;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .coupen-code span b {
        color: #FFF;
        font-family: "Gill Sans Nova";
        font-size: 28px;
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

    @media screen and (max-width:991px) {
        .desktop-banner {
            /* display: none; */
        }

        .banner-title span {
            font-size: 175.498px;
        }

        .banner-title ul li {
            font-size: 80.854px;
        }

        .banner-title ul p {
            font-size: 39.674px;
        }

        .banner-heading h4 {
            font-size: 28px;
            margin: 0;
        }

        .coupen-code span span {
            font-size: 22px;
        }

        .coupen-code span b {
            font-size: 22px;
        }
    }

    @media screen and (max-width:500px) {
        .homepage-banner {
            padding: 1rem 0;
        }

        .banner-title span {
            font-size: 140.498px;
        }

        .banner-title ul li {
            font-size: 60.854px;
        }

        .banner-title ul p {
            font-size: 30.674px;
        }

        .banner-heading h4 {
            font-size: 25px;
            margin: 0;
            line-height: 1.25;
        }

        .coupen-code span span {
            font-size: 18px;
        }

        .coupen-code span b {
            font-size: 18px;
        }

        .timer-box {
            gap: 0.5rem;
        }

        .timer-counter {
            gap: 0.5rem;
        }

        .timer-counter div ul li {
            width: 23.861px;
            height: 26.626px;
            font-size: 19.607px;
        }
    }

    @media screen and (max-width:425px) {

        .banner-title span {
            font-size: 100.498px;
        }

        .banner-title ul li {
            font-size: 40.854px;
        }

        .banner-title ul p {
            font-size: 24.674px;
        }

        .banner-heading h4 {
            font-size: 20px;
            margin: 0;
            line-height: 1.25;
        }

        .timer-box {
            padding-top: 0.5rem;
            gap: 0.5rem;
        }

        .coupen-code span span {
            font-size: 18px;
        }

        .coupen-code span b {
            font-size: 18px;
        }
    }
    @media screen and (max-width:480px) {
        .homepage-banner-img img {
            object-fit: fill;
        }
    }
    </style>
    <div class="homepage-banner">
        <div class="homepage-banner-img">
            <img src="{{media url=wysiwyg/sale/home-charcoal-desktop.png}}" alt="" class="desktop-banner" />
            <img src="{{media url=wysiwyg/sale/home-charcoal-mobile.png}}" alt="" class="mobile-banner" />
        </div>
        <div class="homepage-banner-content">
            <span class="banner-subtitle">up to</span>
            <div class="banner-title">
                <span>50</span>
                <ul>
                    <li>%</li>
                    <p>off</p>
                </ul>
            </div>
            <div class="banner-heading">
                <h4>+ EXTRA {$couponPercentage}% OFF</h4>
                <h4>EVERYTHING {$textToDisplay}</h4>
            </div>
            <div class="timer-box">
                <div class="coupen-code">
                    <span> <span>use code :</span> <b>{$configCouponCode}</b></span>
                </div>
            </div>
        </div>
    </div>
HTML;

                    if ($getHomepageTopSlideBlock->getContent() != $updatedContent) {
                        $getHomepageTopSlideBlock->setContent($updatedContent)->save();
                    }
                }
            }
        }

    }
}
