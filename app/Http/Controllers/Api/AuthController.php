<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request)
    {
        $result = $this->authService->register($request->validated());

        return $this->successResponse([
            'name' => $result['user']->name,
            'email' => $result['user']->email,
            'role' => $result['user']->role,
            'token' => $result['token'],
        ], 'Registered successfully', 201);
    }

    public function login(LoginRequest $request)
    {
        $result = $this->authService->login($request->only('email', 'password'));

        if (!$result) {
            return $this->errorResponse('Invalid login credentials', 401);
        }

        return $this->successResponse([
            'name' => $result['user']->name,
            'email' => $result['user']->email,
            'role' => $result['user']->role,
            'token' => $result['token'],
        ], 'Logged in successfully');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return $this->successResponse(null, 'Logged out successfully');
    }

    public function profile(Request $request)
    {
        return $this->successResponse($request->user(), 'User profile');
    }
}