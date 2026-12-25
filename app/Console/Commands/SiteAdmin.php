<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SiteAdmin extends Command
{
    protected $signature = 'site:admin {email?} {--name=}';

    protected $description = 'Create an owner admin, or set a new password for one who forgot theirs.';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email') ?: (string) $this->ask('Email')));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('That is not an email address.');

            return self::FAILURE;
        }
        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->name = $this->option('name') ?: ($this->ask('Name') ?: $email);
        }
        $password = (string) $this->secret('Password (at least 10 characters, typing stays hidden)');
        if (strlen($password) < 10) {
            $this->error('The password needs at least 10 characters. Run php artisan site:admin to try again.');

            return self::FAILURE;
        }
        $user->fill(['password' => $password, 'role' => 'owner', 'is_active' => true])->save();
        $this->info("Saved. Sign in at ".route('login'));

        return self::SUCCESS;
    }
}
