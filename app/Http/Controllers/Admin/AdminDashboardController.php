<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserMembresia;
use Carbon\Carbon;
use App\Models\Horario;
use App\Models\Membresia;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Clientes registrados (sin admin)
        $clientesRegistrados = User::where('role', 'user')->count();

        // Membresías creadas
        $membresiasActivas = Membresia::count();

        // Asistencias del día (por ahora simuladas)
        // Más adelante se conecta a tabla asistencias
        $asistenciasHoy = 0;

        // Ganancias del mes (simulado por ahora)
        $gananciasMes = 0;

        $horarios = Horario::orderBy('id')->get();

        return view('admin.dashboard', compact(
            'horarios',
            'clientesRegistrados',
            'membresiasActivas',
            'asistenciasHoy',
            'gananciasMes'
        ));

    }
}
