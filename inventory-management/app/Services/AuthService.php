<?php

namespace App\Services;

use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Exceptions\InvalidCredentialsException;
use App\Models\User;
use App\Repository\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $userRepository
    ) {}

    public function register(array $data)
    {
        Log::info('AuthService::register start', [
            'email' => $data['email'] ?? null,
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = $this->userRepository->create($data);
        $token = $user->createToken('auth-token')->plainTextToken;

        Log::info('AuthService::register complete', [
            'user_id' => $user->id,
        ]);

        return [
            'user' => $user,
            'token' => $token
        ];
    }

    public function login(array $data)
    {
        Log::info('AuthService::login start', [
            'email' => $data['email'] ?? null,
        ]);

        $user = $this->userRepository->findByEmail($data['email']);

        if (!$user || !Hash::check($data['password'], $user->password)) {
            Log::warning('AuthService::login failed', [
                'email' => $data['email'] ?? null,
            ]);

            throw new InvalidCredentialsException();

            // throw ValidationException::withMessages([
            //     'email' => ['The provided credentials are incorrect.'],
            // ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        Log::info('AuthService::login complete', [
            'user_id' => $user->id,
        ]);

        return [
            'user' => $user,
            'token' => $token
        ];
    }
    public function profile(User $user)
    {
        return $user;
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}

