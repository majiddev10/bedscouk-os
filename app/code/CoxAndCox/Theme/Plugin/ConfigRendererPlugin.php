<?php

namespace CoxAndCox\Theme\Plugin;

use Magento\Framework\View\Page\Config;
use Magento\Framework\View\Page\Config\Metadata\MsApplicationTileImage;
use Magento\Framework\View\Page\Config\Renderer;
use Magento\Framework\App\RequestInterface;

class ConfigRendererPlugin extends \Magento\Framework\View\Page\Config\Renderer
{

    const NOSTO = 'nosto';
    const ROBOTS = 'robots';

    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @param Config $pageConfig
     * @param \Magento\Framework\View\Asset\MergeService $assetMergeService
     * @param \Magento\Framework\UrlInterface $urlBuilder
     * @param \Magento\Framework\Escaper $escaper
     * @param \Magento\Framework\Stdlib\StringUtils $string
     * @param \Psr\Log\LoggerInterface $logger
     * @param MsApplicationTileImage|null $msApplicationTileImage
     * @param RequestInterface $request
     */
    public function __construct(
        Config                                     $pageConfig,
        \Magento\Framework\View\Asset\MergeService $assetMergeService,
        \Magento\Framework\UrlInterface            $urlBuilder,
        \Magento\Framework\Escaper                 $escaper,
        \Magento\Framework\Stdlib\StringUtils      $string,
        \Psr\Log\LoggerInterface                   $logger,
        MsApplicationTileImage                     $msApplicationTileImage = null,
        RequestInterface                           $request
    )
    {
        $this->request = $request;
        parent::__construct(
            $pageConfig,
            $assetMergeService,
            $urlBuilder,
            $escaper,
            $string,
            $logger,
            $msApplicationTileImage
        );
    }

    /**
     * @param Renderer $subject
     * @param callable $proceed
     * @return mixed
     */
    public function afterRenderMetadata(Renderer $subject, $result)
    {
        $result = '';
        foreach ($this->pageConfig->getMetadata() as $name => $content) {
            $metadataTemplate = $this->getMetadataTemplate($name);
            if (!$metadataTemplate) {
                continue;
            }
            //do not process robots meta if nosto params are found
            if ($this->checkForNostoParams() && $name == self::ROBOTS) {
                continue;
            }
            $content = $this->processMetadataContent($name, $content);
            if ($content) {
                $result .= str_replace(['%name', '%content'], [$name, $content], $metadataTemplate);
            }
        }
        return $result;

    }

    /**
     *
     * returns true if nosto params are found and page has canonical tag
     *
     * @return bool
     */
    private function checkForNostoParams(): bool
    {
        $result = false;
        try {
            $params = $this->request->getParams();
            if (!empty($params)) {
                foreach ($params as $paramKey => $paramValue) {
                    if(!is_array($paramKey)){
                        if (stripos($paramKey, self::NOSTO) !== false) {
                            $result = true;
                            break;
                        }
                    }
                    if(!is_array($paramValue)) {
                        if (stripos($paramValue, self::NOSTO) !== false) {
                            $result = true;
                            break;
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            return false;
        }

        return $result;
    }
}
