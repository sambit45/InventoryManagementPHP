<?php

namespace App\Repository;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class UserRepository
{
    public function create(array $data): User
    {
        Log::info('UserRepository::create', [
            'email' => $data['email'] ?? null,
        ]);

        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        Log::info('UserRepository::findByEmail', [
            'email' => $email,
        ]);

        return User::where('email', $email)->first();
    }
}