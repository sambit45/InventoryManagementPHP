<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\AuthService;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

class AuthController extends Controller
{

    public function __construct(
            private AuthService $authService
    ) {}
    public function register(RegisterRequest $request)
    {
        Log::info('AuthController::register hit', [
            'payload' => $request->validated(),
        ]);

        $result = $this->authService->register($request->validated());
        return response()->json($result, 201);
    }

    public function login(LoginRequest $request)
    {
        Log::info('AuthController::login hit', [
            'payload' => $request->validated(),
        ]);

        $result = $this->authService->login($request->validated());
        return response()->json($result, 200);
    }

    public function profile(Request $request)
    {
        Log::info('AuthController::profile hit', [
            'user_id' => $request->user()?->id,
            'has_authorization_header' => $request->hasHeader('authorization'),
        ]);

        $result = $this->authService->profile(
            $request->user()
        );

        return response()->json($result);
    }

    public function logout(Request $request)
    {
        Log::info('AuthController::logout hit', [
            'user_id' => $request->user()?->id,
        ]);

        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
