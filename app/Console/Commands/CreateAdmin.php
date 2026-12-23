<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'shop:create-admin {email} {--name=Administrator}';

    protected $description = 'Create a user who can sign in to the admin area';

    public function handle(): int
    {
        $data = [
            'name' => $this->option('name'),
            'email' => $this->argument('email'),
            // Prompted so that it does not end up in the shell history.
            'password' => $this->secret('Password (at least 8 characters)'),
        ];

        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email:filter|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::create($data);
        $this->info("Admin {$data['email']} created.");

        return self::SUCCESS;
    }
}
