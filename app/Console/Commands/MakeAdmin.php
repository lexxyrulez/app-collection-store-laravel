<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'store:admin {email} {--name=Super Admin}';

    protected $description = 'Create the super admin account (or reset its password)';

    public function handle(): int
    {
        $password = $this->secret('Choose a password (at least 8 characters)');
        if (strlen((string) $password) < 8) {
            $this->error('Password must be at least 8 characters.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $this->argument('email')]);
        $user->name = $user->name ?: $this->option('name');
        $user->password = Hash::make($password);
        $user->is_admin = true;
        $user->save();

        $this->info("Super admin ready: {$user->email}. Sign in at /admin/login");

        return self::SUCCESS;
    }
}
