<?php

declare(strict_types=1);

namespace FocusHyva\PdpMattressDesign\Plugin\NeutralizeOnHyva;

use Hyva\Theme\Service\CurrentTheme;
use Magento\Catalog\Pricing\Render\FinalPriceBox;

/**
 * Around plugin on FinalPriceBox::setTemplate — sortOrder=100, runs after
 * Focus_PdpMattressDesign's beforeSetTemplate (default sortOrder).
 *
 * Problem:
 *   Focus's before plugin changes the template to their Luma-specific
 *   final_price.phtml which contains inline <style> and jQuery require() calls.
 *   On Hyva those require() calls throw "ReferenceError: require is not defined".
 *
 * Why around, not before:
 *   A before plugin receives args already modified by all higher-priority before
 *   plugins. An around plugin controls what args are forwarded to $proceed(), so
 *   it can pass the original template even after Focus's before plugin changed it.
 *
 * On Luma: $proceed($template) is called unchanged — Focus's modification stands.
 * On Hyva: if Focus swapped in their Luma template, we pass the Magento default
 *          so the price update JS works without any require() dependency.
 */
class FinalPricePlugin
{
    private const FOCUS_LUMA_TEMPLATE = 'Focus_PdpMattressDesign::product/price/final_price.phtml';
    private const MAGENTO_DEFAULT     = 'Magento_ConfigurableProduct::product/price/final_price.phtml';

    public function __construct(private readonly CurrentTheme $currentTheme)
    {
    }

    public function aroundSetTemplate(FinalPriceBox $subject, callable $proceed, string $template): mixed
    {
        if ($this->currentTheme->isHyva() && $template === self::FOCUS_LUMA_TEMPLATE) {
            return $proceed(self::MAGENTO_DEFAULT);
        }

        return $proceed($template);
    }
}
