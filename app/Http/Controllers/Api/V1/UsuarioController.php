<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('rol')->get();

        return response()->json([
            'status' => 'success',
            'data' => UsuarioResource::collection($usuarios),
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'rol_id' => 'required|integer|exists:roles,id',
            'activo' => 'sometimes|boolean',
        ]);

        $usuario = DB::transaction(function () use ($validated) {
            return User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'rol_id' => $validated['rol_id'],
                'activo' => $validated['activo'] ?? true,
            ]);
        });

        $usuario->load('rol');

        return response()->json([
            'status' => 'success',
            'message' => 'Empleado registrado y rol asignado correctamente.',
            'data' => new UsuarioResource($usuario),
        ], 201);
    }

    public function show(string $id)
    {
        $usuario = User::with('rol')->find($id);

        if (!$usuario) {
            return response()->json([
                'status' => 'error',
                'message' => 'Usuario no encontrado.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => new UsuarioResource($usuario),
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'status' => 'error',
                'message' => 'Usuario no encontrado.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password' => 'sometimes|string|min:8',
            'rol_id' => 'sometimes|integer|exists:roles,id',
            'activo' => 'sometimes|boolean',
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $usuario->update($validated);
        $usuario->load('rol');

        return response()->json([
            'status' => 'success',
            'message' => 'Usuario actualizado correctamente.',
            'data' => new UsuarioResource($usuario),
        ], 200);
    }

    public function destroy(string $id)
    {
        $usuario = User::find($id);

        if (!$usuario) {
            return response()->json([
                'status' => 'error',
                'message' => 'Usuario no encontrado.',
            ], 404);
        }

        if ($usuario->id === auth('api')->id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'No puedes eliminar tu propia cuenta de administrador.',
            ], 422);
        }

        $usuario->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Usuario eliminado correctamente.',
        ], 200);
    }
}