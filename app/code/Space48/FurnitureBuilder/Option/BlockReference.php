<?php

namespace Space48\FurnitureBuilder\Option;

use Magento\Cms\Api\BlockRepositoryInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Eav\Model\Entity\Attribute\Source\AbstractSource;

class BlockReference extends AbstractSource
{
    /**
     * @var BlockRepositoryInterface
     */
    private $blockRepository;
    /**
     * @var SearchCriteriaInterface
     */
    private $searchCriteria;

    public function __construct(
        BlockRepositoryInterface $blockRepository,
        SearchCriteriaInterface $searchCriteria
    ){
        $this->blockRepository = $blockRepository;
        $this->searchCriteria = $searchCriteria;
    }

    /**
     * @param int|string $value
     * @return bool|string
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getOptionText($value)
    {
        foreach ($this->getAllOptions() as $option) {
            if ($option['value'] == $value) {
                return $option['label'];
            }
        }

        return false;
    }

    /**
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    private function getStaticBlockReferences()
    {
        /** \Magento\Framework\Api\Search\FilterGroup */
        $this->searchCriteria->setFilterGroups();
        $data = $this->blockRepository->getList($this->searchCriteria);

        return $data->getItems();

    }

    /**
     * @return array
     * @throws \Magento\Framework\Exception\LocalizedException
     */
    public function getAllOptions()
    {
        if ($this->_options === null) {
            $this->_options[] = ['value' => '', 'label' => 'None'];
            foreach ($this->getStaticBlockReferences() as $item) {
                $this->_options[] = ['value' => $item['identifier'], 'label' => $item['identifier']];
            }
        }

        return $this->_options;
    }
}
