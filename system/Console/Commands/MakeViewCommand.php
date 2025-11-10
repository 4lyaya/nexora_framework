<?php

namespace Nexora\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class MakeViewCommand extends Command
{
    protected function configure()
    {
        $this
            ->setName('make:view')
            ->setDescription('Create a new view file')
            ->addArgument('name', InputArgument::REQUIRED, 'View name');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = $input->getArgument('name');
        $viewPath = "app/Views/{$name}.php";

        if (file_exists($viewPath)) {
            $output->writeln("<error>View {$name} already exists!</error>");
            return Command::FAILURE;
        }

        if (!is_dir('app/Views')) {
            mkdir('app/Views', 0777, true);
        }

        $stub = <<<PHP
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>{$name} View</title>
        </head>
        <body>
            <h1>Hello from {$name} view!</h1>
        </body>
        </html>
        PHP;

        file_put_contents($viewPath, $stub);
        $output->writeln("<info>View {$name} created successfully!</info>");

        return Command::SUCCESS;
    }
}
