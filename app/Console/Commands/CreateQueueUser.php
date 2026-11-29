<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateQueueUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:user {--role=staff : Role to assign (staff or admin)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an authenticated staff or admin account';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $role = $this->option('role');
        if (! \in_array($role, ['staff', 'admin'], true)) {
            $this->error('Role must be staff or admin.');

            return self::FAILURE;
        }

        $name = trim($this->ask('Name'));
        $email = strtolower(trim($this->ask('Email')));
        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('A name and valid email address are required.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('An account with that email already exists.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm password');
        if (\strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->error('Passwords must match and be at least 12 characters long.');

            return self::FAILURE;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => $role,
        ]);

        $this->info("Created {$role} account for {$email}.");

        return self::SUCCESS;
    }
}
