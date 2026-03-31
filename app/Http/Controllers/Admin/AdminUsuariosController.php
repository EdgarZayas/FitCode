<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Membresia;

class AdminUsuariosController extends Controller
{
    public function index()
    {
        return view('admin.usuarios_activos', [
            'usuarios' => User::with('membresiaActiva.membresia')->get(),
            'membresias' => Membresia::all(),
        ]);
    }

    public function destroy(User $user)
    {
        // Evita que el admin se elimine a sí mismo accidentalmente
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();
        return redirect()->route('admin.usuarios_activos')->with('success', 'Usuario eliminado correctamente.');
    }
}
