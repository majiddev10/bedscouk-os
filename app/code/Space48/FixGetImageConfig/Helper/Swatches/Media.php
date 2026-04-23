<?php

namespace Space48\FixGetImageConfig\Helper\Swatches;

use Magento\Catalog\Helper\Image;

class Media extends \Magento\Swatches\Helper\Media
{
    public function getImageConfig()
    {
        return $this->viewConfig
            ->getViewConfig()
            ->getMediaEntities(
                'Magento_Catalog',
                Image::MEDIA_TYPE_CONFIG_NODE
            );
    }
}
