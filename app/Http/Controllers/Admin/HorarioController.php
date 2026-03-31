<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::all();
        return view('admin.horarios.index', compact('horarios'));
    }

    public function edit(Horario $horario)
    {
        return view('admin.horarios.edit', compact('horario'));
    }

public function update(Request $request, Horario $horario)
{
    if ($request->has('cerrado')) {
        $horario->update([
            'cerrado' => true,
            'hora_apertura' => null,
            'hora_cierre' => null,
        ]);
    } else {
        $request->validate([
            'hora_apertura' => 'required',
            'hora_cierre' => 'required',
        ]);

        $horario->update([
            'hora_apertura' => $request->hora_apertura,
            'hora_cierre' => $request->hora_cierre,
            'resaltado'      => $request->resaltado,
            'cerrado' => false,
        ]);
    }

    return redirect()->route('admin.horarios.index')
        ->with('success', 'Horario actualizado');
}

public function toggleCerrar(Horario $horario)
{
    $horario->cerrado = !$horario->cerrado;
    $horario->save();

    return back()->with('success', 'Horario actualizado');
}

public function toggleEspecial(Horario $horario)
{
    $horario->especial = !$horario->especial;
    $horario->save();

    return back()->with('success', 'Día especial actualizado');
}

}
