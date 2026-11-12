<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Posicion;

class ClienteController extends Controller
{
    public function dashboard()
    {
        if (auth()->user()->role !== 'cliente') {
            abort(403, 'Acceso denegado.');
        }

        $torneos = Torneo::all();
        return view('cliente.dashboard', compact('torneos'));
    }

    public function inscribir(Request $request, $torneoId)
    {
        if (auth()->user()->role !== 'cliente') {
            abort(403, 'Acceso denegado.');
        }

        $torneo = Torneo::findOrFail($torneoId);

        if ($torneo->estado !== 'Registrado') {
            return redirect()->back()->with('error', 'Este torneo ya no acepta inscripciones.');
        }

        $request->validate([
            'nombre' => 'required|min:3|max:50',
            'delegado' => 'required|min:3|max:50',
        ], [
            'nombre.required' => 'Escribe el nombre del equipo.',
            'nombre.min' => 'El nombre del equipo debe tener al menos 3 letras.',
            'delegado.required' => 'Escribe el nombre del delegado.',
            'delegado.min' => 'El nombre del delegado debe tener al menos 3 letras.',
        ]);

        $yaExiste = Equipo::where('torneo_id', $torneo->id)
                          ->where('nombre', $request->nombre)
                          ->exists();

        if ($yaExiste) {
            return redirect()->back()->withInput()->with('error', 'Ya existe un equipo con ese nombre en este torneo.');
        }

        $equipo = Equipo::create([
            'torneo_id' => $torneo->id,
            'user_id' => auth()->id(),
            'nombre' => $request->nombre,
            'delegado' => $request->delegado,
        ]);

        Posicion::create([
            'torneo_id' => $torneo->id,
            'equipo_id' => $equipo->id,
        ]);

        return redirect()->back()->with('success', '¡Equipo inscrito correctamente!');
    }
}