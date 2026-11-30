<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = DB::transaction(function () use ($validated) {
            return User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'rol_id' => 2, // Blindaje: todo autoregistro nace como Empleado
                'activo' => true,
            ]);
        });

        $user->load('rol');

        return response()->json([
            'status' => 'success',
            'message' => 'Usuario registrado correctamente.',
            'data' => new UsuarioResource($user),
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Credenciales incorrectas.',
            ], 401);
        }

        /** @var User $user */
        $user = auth('api')->user();

        if (!$user->activo) {
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json([
                'status' => 'error',
                'message' => 'Cuenta desactivada. Contacte al dueño de la bodega.',
            ], 403);
        }

        $user->load('rol');

        return response()->json([
            'status' => 'success',
            'message' => 'Inicio de sesión exitoso.',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => config('jwt.ttl', 60) * 60,
            'user' => new UsuarioResource($user),
        ], 200);
    }

    public function me()
    {
        /** @var User $user */
        $user = auth('api')->user();
        $user->load('rol');

        return response()->json([
            'status' => 'success',
            'data' => new UsuarioResource($user),
        ], 200);
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            'status' => 'success',
            'message' => 'Sesión cerrada y token invalidado correctamente.',
        ], 200);
    }
}