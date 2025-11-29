<?php

namespace App\Services\Auth;

use App\Repositories\Auth\UserRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function __construct(
        protected UserRepository $userRepository
    ){}

    public function login(array $credentials): array
    {
        $user = $this->userRepository->findByEmail($credentials['email']);
        if(!$user || !Hash::check($credentials['password'], $user->password)){
            throw ValidationException::withMessages([
                'email'=>['Las credenciales proporcionadas son incorrectas']
            ]);
        }

        $this->userRepository->updateLastLogin($user);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'token' => $token,
            'user' => $user->only('name','email')
        ];
    }

    public function register(array $data):array
    {
        $user = $this->userRepository->create($data);
        
        return [
            'user' => $user,
        ];
    }
    
    public function logout():void
    {
        Auth::user()->currentAccessToken()->delete();
    }

    public function getCurrentUser()
    {
        return Auth::user();
    }
}