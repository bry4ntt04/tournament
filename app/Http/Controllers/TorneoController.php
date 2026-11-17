<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;

class TorneoController extends Controller
{
    /* 1.Guarda un torneo nuevo creado por el administrador.
    2.Parámetros: $request con nombre, deporte y formato.
    3.Retorna: redirección con mensaje de éxito.*/
public function store(Request $request){
$request->validate([
    'nombre' => 'required|min:3|max:100',
    'deporte' => 'required',
    'formato' => 'required',
], [
    'nombre.required' => 'Escribe el nombre del torneo.',
    'nombre.min' => 'El nombre del torneo debe tener al menos 3 letras.',
]);

Torneo::create([
    'user_id' => auth()->id(),
        'nombre' => $request->nombre,
        'deporte' => $request->deporte,
        'fecha_inicio' => now(),
        'formato' => $request->formato,
        'estado' => 'Registrado',]);

return redirect()->back()->with('success', '¡Torneo creado correctamente!');
}
    /*1.Muestra el detalle de un torneo con equipos, partidos y posiciones.
    2.Parámetro: $id del torneo.
    3.Retorna: la vista torneos.show.*/
public function show($id)
{
$torneo = Torneo::with('equipos', 'partidos.local', 'partidos.visita', 'posiciones.equipo')->findOrFail($id);
return view('torneos.show', compact('torneo'));
}
}