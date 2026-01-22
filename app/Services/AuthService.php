<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AuthService
{
    /**
     * Register a new user with default role 'Sales Owner'
     *
     * @param array $data
     * @return array
     */
    public function register(array $data)
    {
        // تشفير الباسورد
        $data['password'] = Hash::make($data['password']);

        // إنشاء المستخدم
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);

        // 1️⃣ التأكد من وجود Role Sales Owner
        $role = Role::firstOrCreate(['name' => 'Sales Owner']);

        // 2️⃣ إعطاء المستخدم الدور
        $user->assignRole($role);

        // 3️⃣ إنشاء Token للمستخدم
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Attempt to log the user in and return token
     *
     * @param array $credentials
     * @return array|null
     */
    public function login(array $credentials)
    {
        if (!Auth::attempt($credentials)) {
            return null;
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * Logout the authenticated user by deleting all tokens
     *
     * @param User $user
     * @return void
     */
    public function logout(User $user)
    {
        $user->tokens()->delete();
    }

    /**
     * Get the currently authenticated user
     *
     * @return User|null
     */
    public function getProfile()
    {
        return Auth::user();
    }
}
