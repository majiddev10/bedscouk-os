<?php

declare(strict_types=1);

namespace Focus\BannersScheduling\Cron;

use Exception;
use Focus\BannersScheduling\Model\CategoryPromotion;
use Focus\BannersScheduling\Model\ExtraOffMain;
use Focus\BannersScheduling\Model\HomepageTopSlider;
use Focus\BannersScheduling\Model\PdpExtraOff;

/**
 * @BannersScheduler
 */
class BannersScheduler
{
    /**
     * @var CategoryPromotion
     */
    private CategoryPromotion $categoryPromotion;

    /**
     * @var ExtraOffMain
     */
    private ExtraOffMain $extraOffMain;

    /**
     * @var HomepageTopSlider
     */
    private HomepageTopSlider $homepageTopSlider;

    /**
     * @var PdpExtraOff
     */
    private PdpExtraOff $pdpExtraOff;

    /**
     * @param CategoryPromotion $categoryPromotion
     * @param ExtraOffMain $extraOffMain
     * @param HomepageTopSlider $homepageTopSlider
     * @param PdpExtraOff $pdpExtraOff
     */
    public function __construct(
        CategoryPromotion $categoryPromotion,
        ExtraOffMain      $extraOffMain,
        HomepageTopSlider $homepageTopSlider,
        PdpExtraOff       $pdpExtraOff
    )
    {
        $this->categoryPromotion = $categoryPromotion;
        $this->extraOffMain = $extraOffMain;
        $this->homepageTopSlider = $homepageTopSlider;
        $this->pdpExtraOff = $pdpExtraOff;
    }

    /**
     * @throws Exception
     */
    public function execute()
    {
        $this->categoryPromotion->setCategoryPromotionBlockContent();
        $this->extraOffMain->setExtraOffMainBlockContent();
        $this->homepageTopSlider->setHomepageTopSliderBlockContent();
        $this->pdpExtraOff->setPdpExtraOffBlockContent();
    }
}
