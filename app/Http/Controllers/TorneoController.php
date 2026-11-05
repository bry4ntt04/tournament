<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Posicion;

class TorneoController extends Controller
{
    public function index()
    {
        $torneos = Torneo::all();
        return view('torneos.index', compact('torneos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'deporte' => 'required',
            'formato' => 'required',
        ]);

        Torneo::create([
            'user_id' => 1,
            'nombre' => $request->nombre,
            'deporte' => $request->deporte,
            'fecha_inicio' => now(),
            'formato' => $request->formato,
            'estado' => 'Registrado'
        ]);

        return redirect()->back()->with('success', '¡Torneo creado correctamente!');
    }

    public function show($id)
    {
        $torneo = Torneo::with('equipos', 'partidos.local', 'partidos.visita', 'posiciones.equipo')->findOrFail($id);
        return view('torneos.show', compact('torneo'));
    }
}