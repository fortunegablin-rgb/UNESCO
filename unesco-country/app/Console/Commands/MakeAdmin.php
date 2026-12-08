<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'unesco:make-admin {email : Email address for the administrator} {--name=Site Administrator}';

    protected $description = 'Create or promote a UNESCO website administrator account';

    public function handle(): int
    {
        $email = strtolower((string) $this->argument('email'));
        $password = $this->secret('Set a strong password for this admin account');
        if (! is_string($password) || strlen($password) < 12) {
            $this->error('Password must contain at least 12 characters.');

            return self::FAILURE;
        }

        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => (string) $this->option('name'),
                'password' => Hash::make($password),
                'is_admin' => true,
            ],
        );
        $this->info("Administrator access enabled for {$user->email}. Sign in at /admin.");

        return self::SUCCESS;
    }
}
