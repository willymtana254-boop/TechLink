<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'admin:create {email}';

    protected $description = 'Create an admin, or make an existing user an admin and reset the password';

    public function handle(): int
    {
        $password = (string) $this->secret('Password(at least 12 characters)');

        if (strlen($password) < 12){
            $this->error('Password too short.')

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' =>$this->argument('email')]);
        $user->forceFill([
            'name'  => $user->name ?? 'Admin',
            'password' => bcrypt($password),
            'is_admin' => true,
        ])->save();

        $this->info('Admin saved.');

        return self::SUCCESS;
    }
}