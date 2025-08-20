<?php

namespace Webito\ArgumentPreferenceTest\Console\Command;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Command\Command;

class EchoTextCommand extends Command
{

    /**
     * @var string
     */
    private string $text;

    /**
     * @param string $text
     * @param string|null $name
     */
    public function __construct(
        string $text = "testo di default",
        ?string $name = null
    ) {
        $this->text = $text;
        parent::__construct($name);
    }

    /**
     * @inheritdoc
     */
    protected function configure()
    {
        $this->setName('echo:cli:text')
            ->setDescription('Stampa un testo in console');
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln("<info>" . $this->text . "</info>");
        return Command::SUCCESS;
    }
}
