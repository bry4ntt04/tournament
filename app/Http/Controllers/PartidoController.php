<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Torneo;
use App\Models\Partido;
use App\Models\Posicion;

class PartidoController extends Controller
{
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
                    'estado' => 'Programado'
                ]);
            }
        }

        return redirect()->back()->with('success', '¡Fixture generado automáticamente con éxito!');
    }

    public function actualizarResultado(Request $request, $id)
    {
        $partido = Partido::findOrFail($id);
        
        $partido->update([
            'goles_local' => $request->goles_local,
            'goles_visita' => $request->goles_visita,
            'estado' => 'Finalizado'
        ]);

        $this->recalcularTabla($partido->torneo_id);

        return redirect()->back()->with('success', '¡Resultado guardado y tabla de posiciones actualizada!');
    }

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