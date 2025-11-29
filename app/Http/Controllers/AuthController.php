<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoginRequest;
use App\Http\Requests\StoreUserRegisterRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct( protected AuthService $authService)
    {
    }
    /**
     * Display a listing of the resource.
     */
    public function login(StoreLoginRequest $request):JsonResponse
    {
         try {
            $result = $this->authService->login($request->validated());

            return response()->json([
                'message' => 'Inicio de sesión exitoso',
                'data' => $result,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al iniciar sesión',
                'error' => $e->getMessage(),
            ], 401);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRegisterRequest $request)
    {
        try {
            $result = $this->authService->register($request->validated());

            return response()->json([
                'message' => 'Usuario registrado exitosamente',
                'data' => $result,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al registrar usuario',
                'error' => $e->getMessage(),
            ], 400);
        }
    }
    
    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'message' => 'Sesión cerrada exitosamente',
        ], 200);
    }

    public function me(): JsonResponse
    {
        return response()->json([
            'data' => $this->authService->getCurrentUser(),
        ], 200);
    }
}
