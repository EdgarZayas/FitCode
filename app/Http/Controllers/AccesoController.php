<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\UserMembresia;

class AccesoController extends Controller
{
    public function validar(Request $request)
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'mensaje' => 'Acceso denegado'
            ], 401);
        }

        $membresiaActiva = UserMembresia::where('user_id', $user->id)
            ->where('estado', 'activa')
            ->whereDate('fecha_fin', '>=', now())
            ->first();

        if (!$membresiaActiva) {
            return response()->json([
                'mensaje' => 'Membresía no válida'
            ], 403);
        }

        return response()->json([
            'mensaje' => 'Permitir acceso al gimnasio'
        ]);
    }
}
