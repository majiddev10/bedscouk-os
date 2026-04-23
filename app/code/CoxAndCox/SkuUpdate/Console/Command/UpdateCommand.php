<?php

namespace CoxAndCox\SkuUpdate\Console\Command;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Magento\Framework\App\State;
use Magento\Framework\Exception\AlreadyExistsException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Exception\StateException;
use Magento\Framework\File\Csv;
use Magento\Framework\Filesystem\DirectoryList;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputOption;

class UpdateCommand extends Command
{
    const FILE = 'file';

    /**
     * @var State
     */
    private $state;
    /**
     * @var Csv
     */
    private $csv;
    /**
     * @var DirectoryList
     */
    private $directoryList;
    /**
     * @var ProductRepositoryInterface
     */
    private $productRepository;

    /**
     * UpdateCommand constructor.
     * @param State $state
     * @param Csv $csv
     * @param DirectoryList $directoryList
     * @param ProductRepositoryInterface $productRepository
     */
    public function __construct(
        State $state,
        Csv $csv,
        DirectoryList $directoryList,
        ProductRepositoryInterface $productRepository
    ) {
        $this->state = $state;
        parent::__construct();
        $this->csv = $csv;
        $this->directoryList = $directoryList;
        $this->productRepository = $productRepository;
    }

    /**
     * {@inheritdoc}
     * @throws \InvalidArgumentException
     */
    public function configure()
    {
        $options = [
            new InputOption(
                self::FILE,
                null,
                InputOption::VALUE_REQUIRED,
                "File"
            ),
        ];

        $this->setName('space48:skuupdate:update');
        $this->setDescription('Update Sku');
        $this->setDefinition($options);
        parent::configure();
    }

    /**
     * {@inheritdoc}
     * @throws \InvalidArgumentException
     * @throws LocalizedException
     */
    public function execute(InputInterface $input, OutputInterface $output)
    {
        $this->state->setAreaCode('adminhtml');

        $file = $input->getOption(self::FILE);
        $path = $this->directoryList->getRoot() . '/' . $file;

        if (!file_exists($path)) {
            $output->writeln('File not exist, path ' . $path);
        } else {
            $csvData = $this->csv->getData($file);
            foreach ($csvData as $key => $data) {
                if ($key == 0) {
                    continue;
                }
                $product = false;
                /** @var \Magento\Catalog\Api\Data\ProductInterface $product */
                try {
                    $product = $this->productRepository->get($data[0]);
                } catch (NoSuchEntityException $e) {
                    $output->writeln("Product with SKU: $data[0] NOT FOUND");
                }
                if ($product) {
                    $product->setSku($data[1]);

                    /*
                     * Fix Magento thinking that entire media gallery has changed when nothing is changed.
                     *
                     * See: https://github.com/magento/magento2/issues/6803
                     */
                    $product->unsetData('media_gallery');

                    try {
                        $this->productRepository->save($product);
                        $output->writeln("Product with SKU:$data[0] updated to: $data[1]");
                    } catch (AlreadyExistsException $e) {
                        $output->writeln("Product with SKU: $data[0] exception: ".$e->getMessage());
                    } catch (CouldNotSaveException $e) {
                        $output->writeln("Product with SKU: $data[0] exception: ".$e->getMessage());
                    } catch (InputException $e) {
                        $output->writeln("Product with SKU: $data[0] exception: ".$e->getMessage());
                    } catch (StateException $e) {
                        $output->writeln("Product with SKU: $data[0] exception: ".$e->getMessage());
                    }
                }
                unset($product);
            }
        }
    }
}
