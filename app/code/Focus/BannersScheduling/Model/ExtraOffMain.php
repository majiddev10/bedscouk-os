<?php

declare(strict_types=1);

namespace Focus\BannersScheduling\Model;

use Exception;
use Focus\BannersScheduling\Helper\Adminhtml\Data;
use Magento\Cms\Model\BlockFactory;

/**
 * @ExtraOffMain
 */
class ExtraOffMain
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
    public function setExtraOffMainBlockContent()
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

                    $getExtraOffMainBlock = $this->blockFactory->create()->load(
                        'extra-off-main',
                        'identifier');

                    $couponCode = strtoupper($couponCode);
                    $updatedContent = <<<HTML
<style>
    .top-bar-slider p,
    .top-bar-slider a,
    .top-bar-slider div,
    .top-bar-slider span {
        font-family: "Gill Sans Nova";
        text-decoration: none;
    }

    .top-bar-slider {
        position: relative;
    }

    .top-bar-slider i {
        cursor: pointer;
    }

    body .block-static-block {
        margin-bottom: 0 !important;
    }

    .slider-container {
        overflow: hidden;
        width: 100%;
        background-color: #36454F;
        position: relative;
    }

    .non-slider-wrapper {
       
        transition: transform 0.5s ease-in-out;
    }

    .slider-item {
        display: block;
        align-items: center;
        justify-content: center;
        min-width: 33.33%;
        box-sizing: border-box;
        flex: 0 0 auto;
        background-color: #36454F;
        color: #fff;
        font-size: 13px;
        font-weight: bold;
        line-height: 1;
        text-align: center;
        padding: 10px 16px;
        margin-bottom: 0;
        font-family: "Gill Sans Nova";
        letter-spacing: 0.05rem;
    }

    .slider-item p {
        display: flex;
        gap: 5px;
        align-items: center;
    }

    /* Slider navigation icons */
    .slider-container .slider-nav-icon {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1rem;
        color: white;
        cursor: pointer;
        z-index: 2;
    }

    .slider-container .slider-nav-icon:hover {
        background: transparent;
    }

    .slider-container .slider-nav-icon.prev {
        left: 0;
        padding: 0 0 0 5px;
        display: none;
    }

    .slider-container .slider-nav-icon.next {
        right: 0;
        padding: 0 5px 0 0;
        display: none;
    }

    /* Mobile adjustments */
    @media (max-width: 1023px) {
        .slider-item {
            min-width: 100%;
            box-sizing: border-box;
            flex: 0 0 auto;
        }

        .slider-container .slider-nav-icon.prev,
        .slider-container .slider-nav-icon.next {
            display: block;
        }
    }


    @media screen and (max-width: 375px) {
        .extra-off-text {
            font-size: 10px !important;
        }
    }

    @media screen and (max-width: 425px) {
        .top-bar-slider .slider-item {
            font-size: 11px;
        }
    }

    .top-bar-slider .extra-off-text {
        text-align: center;
        font-family: "Gill Sans Nova", Arial, sans-serif;
        margin: auto;
    }

    .top-bar-slider .promo-text {
        font-size: 18px;
        font-weight: bold;
        display: block; /* Ensures it spans its own line */
    }

    .top-bar-slider .promo-text span.small-upto {
        font-size: calc(18px - 60%);
        vertical-align: calc(19px - 120%);
    }
  .top-bar-slider .timer-container  {
   display: inline-block;
  }
    .top-bar-slider .timer-container > span {
        text-align: center;
        display: inline-block;
    }

    .top-bar-slider .timer-and-code {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px; /* Space between the timer and promo code */
    }

    .top-bar-slider .timer {
        font-size: 18px;
        font-weight: bold;
        margin: 0; /* Removes extra margin */
        text-transform: uppercase;
        display: flex; /* Ensures the spans align properly in a row */
        gap: 10px; /* Space between the boxes */
    }

    .top-bar-slider .timer span.box {
        display: inline-block;
        padding: 0px 0px;
        border: 1px solid #fff;
        border-radius: 0px;
        background-color: #ffffff;
        color: #9a2a42;
        min-width: 38px;
        text-align: center;
        border-radius: 4px;
    }

    .top-bar-slider .promo-code {
        font-size: 18px;
        margin: 0; /* Removes extra margin */
    }

    /* Responsive font sizes */
    @media screen and (max-width: 1024px) {
        .top-bar-slider .promo-text, .top-bar-slider .timer, .top-bar-slider .promo-code {
            font-size: 16px; /* Reduce font size for tablets */
        }
        .top-bar-slider .promo-text span.small-upto {
            font-size: calc(16px - 60%);
            vertical-align: calc(17px - 120%);
        }
    }

    @media screen and (max-width: 768px) {
        .top-bar-slider .promo-text, .top-bar-slider .timer, .top-bar-slider .promo-code {
            font-size: 14px; /* Further reduce for smaller screens */
        }
        .top-bar-slider .timer span.box {
            min-width: 40px;
        }
        .top-bar-slider .promo-text span.small-upto {
            font-size: calc(14px - 60%);
            vertical-align: calc(15px - 120%);
        }
    }

    @media screen and (max-width: 480px) {
        .top-bar-slider .promo-text, .top-bar-slider .timer, .top-bar-slider .promo-code {
            font-size: 12px; /* Smallest font size for mobile devices */
        }
        .top-bar-slider .timer span.box {
            min-width: 30px;
        }
        .top-bar-slider .promo-text span.small-upto {
            font-size: calc(12px - 60%);
            vertical-align: calc(13px - 120%);
        }
    }

    @media screen and (max-width: 402px) {
        .top-bar-slider .promo-text, .top-bar-slider .timer, .top-bar-slider .promo-code {
            font-size: 10px; /* Smallest font size for mobile devices */
        }
    }

    /* For desktop screens */
    @media screen and (min-width: 1024px) {
        .top-bar-slider .slider-item.extra-off-text {
            display: flex; /* Enable flexbox for horizontal alignment */
            align-items: center; /* Vertically center items */
            justify-content: center; /* Center all items */
            gap: 20px; /* Adjust spacing between items */
            text-align: center; /* Center-align the content */
        }

        .top-bar-slider .promo-text {
            margin: 0; /* Remove extra margin for inline layout */
            font-size: 18px; /* Maintain font size for desktop */
        }

        .top-bar-slider .timer-and-code {
            display: flex; /* Horizontal alignment for timer and code */
            align-items: center;
            gap: 10px; /* Space between the timer and promo code */
        }

        .top-bar-slider .timer {
            font-size: 16px; /* Keep timer font size consistent */
        }

        .top-bar-slider .promo-code {
            font-size: 18px; /* Keep promo code font size consistent */
            margin: 0; /* Remove extra margin */
        }
    }
</style>
<div class="top-bar-slider">
    <div class="slider-container">
        <!-- Slider Content -->
        <div class="non-slider-wrapper">
            <div class="slider-item extra-off-text">
                <!-- Top Line -->
                <div class="promo-text">
                    <span class="small-upto">UP TO</span><span> 50% OFF + EXTRA {$couponPercentage}% OFF EVERYTHING - </span>
                     <span class="timer-container"> <span class="saleday">{$textToDisplay}</span> <span class="timer-and-code"> <p class="promo-code">USE CODE: <strong>{$configCouponCode}</strong></p></span></span>
                </div>
                <!-- Bottom Line -->

            </div>
        </div>
    </div>
</div>
HTML;

                    if ($getExtraOffMainBlock->getContent() != $updatedContent) {
                        $getExtraOffMainBlock->setContent($updatedContent)->save();
                    }
                }
            }
        }

    }
}
