<?php
declare(strict_types=1);

namespace Focus\StorageAddons\Command;

use Focus\StorageAddons\Model\AddonsCustomizableOption;
use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Class StorageAddonsSync
 *
 * @package Focus\StorageAddons\Command
 */
class StorageAddonsSync extends Command
{
    /**
     * @param AddonsCustomizableOption $addonsCustomizableOption
     * @param State $state
     * @param string|null $name
     */
    public function __construct(
        private readonly AddonsCustomizableOption $addonsCustomizableOption,
        private State                             $state,
        ?string                                   $name = null
    )
    {
        parent::__construct($name);
    }

    /**
     * @return void
     */
    protected function configure()
    {
        $this->setName('focus:storage-addons-options:sync')
            ->setDescription('Add storage addons to the configurable products customizable options');
        parent::configure();
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     * @throws LocalizedException
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $this->state->setAreaCode(Area::AREA_ADMINHTML);

        $output->writeln('Start syncing storage addons to configurable products customizable options');
        $this->addonsCustomizableOption->addAddonsAsCustomisableOption(true, $output);;
        $output->writeln('Syncing storage addons to configurable products customizable options completed');

        return Command::SUCCESS;
    }
}
