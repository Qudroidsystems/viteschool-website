<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\User;
use App\Support\ContentUpdate;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;

class SiteInstall extends Command
{
    protected $signature = 'site:install';

    protected $description = 'Create the database, the tables, the starting content and the first admin. Safe to run again.';

    public function handle(): int
    {
        if (! config('app.key')) {
            $this->call('key:generate', ['--force' => true]);
        }
        $this->createDatabase();
        $this->call('migrate', ['--force' => true]);

        if (Product::doesntExist()) {
            $this->call('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true]);
        }
        if (ContentUpdate::run()) {
            $this->info('Added the newest apps and features.');
        }
        if (User::doesntExist()) {
            $this->info('Now create the first admin.');
            if ($this->call('site:admin') !== self::SUCCESS) {
                return self::FAILURE;
            }
        }
        $this->info('Ready: '.config('app.url'));

        return self::SUCCESS;
    }

    private function createDatabase(): void
    {
        $c = config('database.connections.'.config('database.default'));
        if (! in_array($c['driver'], ['mysql', 'mariadb'], true)) {
            return;
        }
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            if (! str_contains($e->getMessage(), '1049')) { // 1049: unknown database
                throw $e;
            }
            $dsn = $c['unix_socket'] ? "mysql:unix_socket={$c['unix_socket']}" : "mysql:host={$c['host']};port={$c['port']}";
            (new PDO($dsn, $c['username'], $c['password']))->exec('CREATE DATABASE `'.str_replace('`', '', $c['database']).'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
            $this->info('Created the database '.$c['database'].'.');
            DB::purge();
        }
    }
}
