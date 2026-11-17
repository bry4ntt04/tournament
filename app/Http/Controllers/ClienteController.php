<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Posicion;

class ClienteController extends Controller
{
/* 1.Muestra el panel del cliente con los torneos disponibles.
2.Retorna: la vista cliente.dashboard.*/
public function dashboard()    {
    $torneos = Torneo::all();
    return view('cliente.dashboard', compact('torneos'));}

/* 1.Inscribe un equipo del cliente en un torneo.
2.Parámetros: $request (nombre y delegado) y $torneoId.
3.Retorna: redirección con mensaje de éxito o de error.*/
public function inscribir(Request $request, $torneoId)    {
    $torneo = Torneo::findOrFail($torneoId);

    if ($torneo->estado !== 'Registrado') {
    return redirect()->back()->with('error', 'Este torneo ya no acepta inscripciones.');}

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