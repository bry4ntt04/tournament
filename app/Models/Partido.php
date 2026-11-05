<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    use HasFactory;

    protected $table = 'partidos';

    protected $fillable = [
        'torneo_id',
        'equipo_local_id',
        'equipo_visita_id',
        'goles_local',
        'goles_visita',
        'estado'
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function local()
    {
        return $this->belongsTo(Equipo::class, 'equipo_local_id');
    }

    public function visita()
    {
        return $this->belongsTo(Equipo::class, 'equipo_visita_id');
    }
}