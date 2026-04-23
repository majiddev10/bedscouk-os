<?php

namespace Focus\PdpMattressDesign\Plugin;

use Magento\Catalog\Block\Product\View\Gallery;
use Magento\Catalog\Helper\Image;

class PdpGalleryThumb
{
    /**
     * @var Image
     */
    protected $imageHelper;

    public function __construct(Image $imageHelper)
    {
        $this->imageHelper = $imageHelper;
    }

    public function afterGetGalleryImagesJson(Gallery $subject, $result)
    {
        $images = json_decode($result, true);
        if (!is_array($images)) {
            return $result;
        }

        $product = $subject->getProduct();
        if (!$product) {
            return $result;
        }

        $attributeSetId = (int) $product->getAttributeSetId();

        // Map attribute set ID to the view.xml image role
        $roleMap = [
            66 => 'product_page_gallery_thumb_custom_garden_moda',
            41 => 'product_page_gallery_thumb_custom_mattress',
        ];

        if (!isset($roleMap[$attributeSetId])) {
            return $result;
        }

        $role = $roleMap[$attributeSetId];

        foreach ($images as &$image) {
            $imageUrl = $this->removeImageUrlExtraParams($image['thumb']);
            $image['thumb'] = $imageUrl;
            if (empty($image['file'])) {
                continue;
            }

            $imageUrl = $this->imageHelper
                ->init($product, $role, ['image_file' => $image['file']])
                ->getUrl();
        }

        return json_encode($images);
    }

    /**
     * @param $url
     * @return string
     */
    public function removeImageUrlExtraParams($url): string
    {
        $parsedUrl = parse_url($url);
        return "{$parsedUrl['scheme']}://{$parsedUrl['host']}{$parsedUrl['path']}";
    }
}
