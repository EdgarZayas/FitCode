<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Membresia;
use App\Models\UserMembresia;
use Carbon\Carbon;

class UserMembresiaController extends Controller
{
    public function index()
    {
        $usuarios = User::with('membresiaActiva.membresia')->get();
        $membresias = Membresia::all();

        return view('admin.usuarios_activos', compact(
            'usuarios',
            'membresias'
        ));
    }

public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'membresia_id' => 'required|exists:membresias,id',
    ]);

    $membresia = Membresia::findOrFail($request->membresia_id);

    UserMembresia::where('user_id', $request->user_id)
        ->where('estado', 'activa')
            ->update(['estado' => 'inactiva']);

    $fechaInicio = now();
    $fechaFin = $fechaInicio->copy()->addDays($membresia->duracion_dias);

    UserMembresia::create([
        'user_id' => $request->user_id,
        'membresia_id' => $membresia->id,
        'fecha_inicio' => $fechaInicio,
        'fecha_fin' => $fechaFin,
        'estado' => 'activa',
    ]);

    return back()->with('success', 'Membresía asignada correctamente');
}


    public function cancelar($id)
    {
        $registro = UserMembresia::findOrFail($id);
        $registro->update(['estado' => 'inactiva']);

        return back()->with('success', 'Membresía cancelada');
    }
}
