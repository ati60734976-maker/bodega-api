<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\RolResource;
use App\Models\Rol;

class RolController extends Controller
{
    public function index()
    {
        $roles = Rol::all();

        return response()->json([
            'status' => 'success',
            'data' => RolResource::collection($roles),
        ], 200);
    }
}