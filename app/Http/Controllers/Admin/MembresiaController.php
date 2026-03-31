<?php

namespace App\Http\Controllers\Admin;

use App\Models\Membresia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MembresiaController extends Controller
{
    public function index()
    {
        $membresias = Membresia::all();
        return view('admin.membresias.index', compact('membresias'));
    }

    // Ya no necesitas public function create() ni public function edit() 
    // porque los formularios están integrados en el index.blade.php

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'duracion_dias' => 'required|integer|min:1|max:9999999999',
            'precio' => 'required|numeric|min:0|max:9999999999',
        ]);

        Membresia::create($request->all());

        return redirect()->route('admin.membresias.index')->with('success', 'Membresía creada con éxito.');
    }

    public function update(Request $request, Membresia $membresia)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'duracion_dias' => 'required|integer|min:1|max:9999999999', // Asegúrate de que coincida con tu DB
            'precio' => 'required|numeric|min:0|max:9999999999',
        ]);

        $membresia->update($request->all());

        return redirect()->route('admin.membresias.index')->with('success', 'Membresía actualizada con éxito.');
    }

    public function destroy(Membresia $membresia)
    {
        $membresia->delete();
        return redirect()->route('admin.membresias.index')->with('success', 'Membresía eliminada.');
    }
}