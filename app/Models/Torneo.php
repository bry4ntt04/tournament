<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Torneo extends Model
{
    use HasFactory;

    protected $table = 'torneos';

    protected $fillable = [
        'user_id',
        'nombre',
        'deporte',
        'fecha_inicio',
        'formato',
        'estado'
    ];

    public function equipos()
    {
        return $this->hasMany(Equipo::class);
    }

    public function partidos()
    {
        return $this->hasMany(Partido::class);
    }

    public function posiciones()
    {
        return $this->hasMany(Posicion::class);
    }
}