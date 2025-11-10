<?php

namespace Nexora\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class MakeControllerCommand extends Command
{
    protected function configure()
    {
        $this
            ->setName('make:controller') // <-- ini penting
            ->setDescription('Create a new controller file')
            ->addArgument('name', InputArgument::REQUIRED, 'Controller name');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = $input->getArgument('name');
        $controllerPath = "app/Controllers/{$name}.php";

        if (file_exists($controllerPath)) {
            $output->writeln("<error>Controller {$name} already exists!</error>");
            return Command::FAILURE;
        }

        $stub = <<<PHP
        <?php

        namespace App\Controllers;

        class {$name}
        {
            public function index()
            {
                echo "Hello from {$name}";
            }
        }
        PHP;

        file_put_contents($controllerPath, $stub);
        $output->writeln("<info>Controller {$name} created successfully!</info>");

        return Command::SUCCESS;
    }
}
