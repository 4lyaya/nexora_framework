<?php

namespace Nexora\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

class ServeCommand extends Command
{
    protected static $defaultDescription = 'Serve Nexora development server';

    protected function configure(): void
    {
        $this->setName('serve')
            ->setDescription(self::$defaultDescription)
            ->addOption('host', null, InputOption::VALUE_OPTIONAL, 'Host', 'localhost')
            ->addOption('port', null, InputOption::VALUE_OPTIONAL, 'Port', '8000');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $host = $input->getOption('host');
        $port = $input->getOption('port');

        $docRoot = NEXORA_ROOT . '/public';

        if (!is_dir($docRoot)) {
            $output->writeln("<error>Public folder not found at {$docRoot}</error>");
            return Command::FAILURE;
        }

        $output->writeln("Starting Nexora development server at http://{$host}:{$port}");
        $output->writeln("Document root: {$docRoot}");

        // Windows friendly
        $cmd = sprintf('php -S %s:%s -t %s', $host, $port, $docRoot);
        passthru($cmd);

        return Command::SUCCESS;
    }
}
