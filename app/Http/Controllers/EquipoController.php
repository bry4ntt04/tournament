<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipo;
use App\Models\Posicion;

class EquipoController extends Controller
{
    public function store(Request $request, $torneoId)
    {
        $request->validate([
            'nombre' => 'required',
            'delegado' => 'required',
        ]);

        $equipo = Equipo::create([
            'torneo_id' => $torneoId,
            'nombre' => $request->nombre,
            'delegado' => $request->delegado,
        ]);

        Posicion::create([
            'torneo_id' => $torneoId,
            'equipo_id' => $equipo->id,
            'PJ' => 0, 'PG' => 0, 'PE' => 0, 'PP' => 0, 'GF' => 0, 'GC' => 0, 'PTS' => 0
        ]);

        return redirect()->back()->with('success', '¡Equipo registrado con éxito!');
    }
}