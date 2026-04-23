<?php

namespace CoxAndCox\Swatches\Block\Product\Renderer\Listing;

use Magento\Swatches\Block\Product\Renderer\Listing\Configurable as DefaultConfigurable;
use Magento\Swatches\Model\Swatch;

class Configurable extends DefaultConfigurable
{
    public const SWATCH_IMAGE_LISTING = 'swatch_image_listing';

    /**
     * Get Swatch image size config data.
     *
     * @return string
     * @since 100.2.5
     */
    public function getJsonSwatchSizeConfig()
    {
        $imageConfig = $this->swatchMediaHelper->getImageConfig();
        $sizeConfig = [];

        $sizeConfig[self::SWATCH_IMAGE_NAME]['width'] = $imageConfig[self::SWATCH_IMAGE_LISTING]['width'];
        $sizeConfig[self::SWATCH_IMAGE_NAME]['height'] = $imageConfig[self::SWATCH_IMAGE_LISTING]['height'];
        $sizeConfig[self::SWATCH_THUMBNAIL_NAME]['height'] = $imageConfig[Swatch::SWATCH_THUMBNAIL_NAME]['height'];
        $sizeConfig[self::SWATCH_THUMBNAIL_NAME]['width'] = $imageConfig[Swatch::SWATCH_THUMBNAIL_NAME]['width'];

        return $this->jsonEncoder->encode($sizeConfig);
    }
}