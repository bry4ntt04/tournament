<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    use HasFactory;

    protected $table = 'equipos';

    protected $fillable = [
        'torneo_id',
        'user_id',
        'nombre',
        'delegado'
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function partidosLocal()
    {
        return $this->hasMany(Partido::class, 'equipo_local_id');
    }

    public function partidosVisita()
    {
        return $this->hasMany(Partido::class, 'equipo_visita_id');
    }

    public function posiciones()
    {
        return $this->hasMany(Posicion::class);
    }
}