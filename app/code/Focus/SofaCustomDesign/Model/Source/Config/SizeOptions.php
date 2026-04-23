<?php
declare(strict_types=1);
namespace Focus\SofaCustomDesign\Model\Source\Config;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;
use Magento\Eav\Model\Config;
class SizeOptions extends AbstractSource
{
    protected $eavConfig;
 
    public function __construct(
            Config $eavConfig
    
    ) {
        $this->eavConfig = $eavConfig;
    }

    public function getAllOptions()
    {

        $attributeCode = "sofa_size";
        $attribute = $this->eavConfig->getAttribute('catalog_product', $attributeCode);
        $options = $attribute->getSource()->getAllOptions();
        $this->_options = [];
        foreach($options as $option) {
            //print_r($option);
            if ($option['value'] > 0) {
                $value = $option['value'];
                $label = $option['label']; 
                $this->_options[] = ['label' => $label, 'value' => $value];
            }
        }

        return $this->_options;
    }
    
}