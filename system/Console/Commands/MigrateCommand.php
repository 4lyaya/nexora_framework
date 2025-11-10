<?php

namespace Nexora\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Nexora\Core\Database;
use Nexora\Core\Config;

class MigrateCommand extends Command
{
    protected static $defaultName = 'migrate';
    protected static $defaultDescription = 'Run all database migrations';

    protected function configure(): void
    {
        $this->setName('migrate')
            ->setDescription(self::$defaultDescription);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // Load .env sebelum koneksi database
        Config::load(__DIR__ . '/../../../../.env');

        // Pastikan database terkoneksi (auto-create jika belum ada)
        Database::connect();

        // Path folder migration
        $migrationPath = NEXORA_ROOT . '/database/migrations';
        $migrations = glob($migrationPath . '/*.php');

        if (!$migrations) {
            $output->writeln("<info>No migrations found in {$migrationPath}.</info>");
            return Command::SUCCESS;
        }

        foreach ($migrations as $file) {
            require $file;
            $output->writeln("Migrated: " . basename($file));
        }

        $output->writeln("<info>All migrations done.</info>");
        return Command::SUCCESS;
    }
}
