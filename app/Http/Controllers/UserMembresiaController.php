<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\UserMembresia;
use Illuminate\Http\Request;

class UserMembresiaController extends Controller
{
    public function index()
    {
        $membresias = \App\Models\Membresia::all();
        $membresiaActiva = auth()->user()->membresiaActiva;

        return view('usuario.membresias.index', compact('membresias', 'membresiaActiva'));
    }

    public function adquirir(Membresia $membresia)
    {
        $user = auth()->user();

        // Evitar que el usuario adquiera una nueva membresía si ya tiene una activa
        if ($user->membresiaActiva) {
            return back()->with('error', 'Ya tienes una membresía activa.');
        }

        // Marcar como inactiva cualquier membresía activa previa (por si hay datos inconsistentes)
        UserMembresia::where('user_id', $user->id)
            ->where('estado', 'activa')
            ->update(['estado' => 'inactiva']);

        $fechaInicio = now();
        $fechaFin = $fechaInicio->copy()->addDays($membresia->duracion_dias);

        UserMembresia::create([
            'user_id' => $user->id,
            'membresia_id' => $membresia->id,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'estado' => 'activa',
        ]);

        return back()->with('success', 'Membresía adquirida correctamente.');
    }

    public function historial()
    {
        $historial = UserMembresia::where('user_id', auth()->id())
            ->with('membresia')
            ->orderByDesc('fecha_inicio')
            ->orderByDesc('created_at')
            ->get();

        return view('usuario.membresias.historial', compact('historial'));
    }
}
