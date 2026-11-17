<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Partido;
use App\Models\Posicion;

class PartidoController extends Controller
{
    /*1.Genera el fixture (todos contra todos) de un torneo.
    2.Retorna: redirección con mensaje de éxito o de error.*/
    public function generarFixture($torneoId)
    {
        $torneo = Torneo::with('equipos')->findOrFail($torneoId);
        $equipos = $torneo->equipos;

        if ($equipos->count() < 2) {
            return redirect()->back()->with('error', 'Se necesitan al menos 2 equipos inscritos para generar el fixture.');
        }

        Partido::where('torneo_id', $torneoId)->delete();

    // Algoritmo Round-Robin simple
    for ($i = 0; $i < count($equipos); $i++) {
    for ($j = $i + 1; $j < count($equipos); $j++) {
        Partido::create([
            'torneo_id' => $torneoId,
            'equipo_local_id' => $equipos[$i]->id,
            'equipo_visita_id' => $equipos[$j]->id,
            'goles_local' => 0,
            'goles_visita' => 0,
            'estado' => 'Programado']);
            }
        }

    // El torneo pasa a "En curso" y ya no acepta inscripciones
    $torneo->update(['estado' => 'En curso']);

    return redirect()->back()->with('success', '¡Fixture generado automáticamente con éxito!');
    }

    /*
    1Guarda el resultado de un partido y recalcula la tabla de posiciones.
    2Parámetros: $request (goles_local y goles_visita) y $id del partido.
    3Retorna: redirección con mensaje de éxito.
     */
    public function actualizarResultado(Request $request, $id)
    {
        $request->validate([
            'goles_local' => 'required|integer|min:0',
            'goles_visita' => 'required|integer|min:0',
        ], [
            'goles_local.required' => 'Escribe los goles del equipo local.',
            'goles_visita.required' => 'Escribe los goles del equipo visitante.',
            'goles_local.integer' => 'Los goles deben ser un número entero.',
            'goles_visita.integer' => 'Los goles deben ser un número entero.',
            'goles_local.min' => 'Los goles no pueden ser negativos.',
            'goles_visita.min' => 'Los goles no pueden ser negativos.',
        ]);

        $partido = Partido::findOrFail($id);

        $partido->update([
            'goles_local' => $request->goles_local,
            'goles_visita' => $request->goles_visita,
            'estado' => 'Finalizado'
        ]);

        $this->recalcularTabla($partido->torneo_id);

        return redirect()->back()->with('success', '¡Resultado guardado y tabla de posiciones actualizada!');
    }

    /*
    1Recalcula la tabla de posiciones de un torneo con los partidos finalizados, parámetro: $torneoId del torneo.
    */
    private function recalcularTabla($torneoId)
    {
        Posicion::where('torneo_id', $torneoId)->update([
            'PJ' => 0, 'PG' => 0, 'PE' => 0, 'PP' => 0, 'GF' => 0, 'GC' => 0, 'PTS' => 0
        ]);

        $partidosFinalizados = Partido::where('torneo_id', $torneoId)->where('estado', 'Finalizado')->get();

        foreach ($partidosFinalizados as $p) {
            $local = Posicion::where('torneo_id', $torneoId)->where('equipo_id', $p->equipo_local_id)->first();
            $visita = Posicion::where('torneo_id', $torneoId)->where('equipo_id', $p->equipo_visita_id)->first();

            if ($local && $visita) {
                $local->PJ += 1;
                $visita->PJ += 1;

                $local->GF += $p->goles_local;
                $local->GC += $p->goles_visita;
                $visita->GF += $p->goles_visita;
                $visita->GC += $p->goles_local;

                if ($p->goles_local > $p->goles_visita) {
                    $local->PG += 1;
                    $local->PTS += 3;
                    $visita->PP += 1;
                } elseif ($p->goles_local < $p->goles_visita) {
                    $visita->PG += 1;
                    $visita->PTS += 3;
                    $local->PP += 1;
                } else {
                    $local->PE += 1;
                    $local->PTS += 1;
                    $visita->PE += 1;
                    $visita->PTS += 1;
                }

                $local->save();
                $visita->save();
            }
        }
    }
}