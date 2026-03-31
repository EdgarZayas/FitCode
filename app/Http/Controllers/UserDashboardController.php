<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Horario;

class UserDashboardController extends Controller
{
    public function index()
    {
        $horarios = Horario::orderBy('id')->get();

        return view('usuario.dashboard', compact('horarios'));
    }
}
