<?php

namespace Nexora\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class MakeModelCommand extends Command
{
    protected function configure()
    {
        $this
            ->setName('make:model')
            ->setDescription('Create a new model file')
            ->addArgument('name', InputArgument::REQUIRED, 'Model name');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = $input->getArgument('name');
        $modelPath = "app/Models/{$name}.php";

        if (file_exists($modelPath)) {
            $output->writeln("<error>Model {$name} already exists!</error>");
            return Command::FAILURE;
        }

        if (!is_dir('app/Models')) {
            mkdir('app/Models', 0777, true);
        }

        $stub = <<<PHP
        <?php

        namespace App\Models;

        class {$name}
        {
            protected \$table = '';

            public function all()
            {
                // logic ambil semua data
            }

            public function find(\$id)
            {
                // logic cari data by id
            }
        }
        PHP;

        file_put_contents($modelPath, $stub);
        $output->writeln("<info>Model {$name} created successfully!</info>");

        return Command::SUCCESS;
    }
}
