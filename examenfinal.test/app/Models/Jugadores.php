<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Jugadores extends Model
{
    use HasFactory;

    protected $fillable = [
        'cedula',
        'nombre',
        'posiscion',
        'fecha_nacimiento',
        'imagen_url',
        'imagen_public_id',
        'equipo_id',
    ];

    protected $guarded = [
        'urlFoto',
    ];

    public function equipos()
    {
        return $this->belongsTo(Equipos::class);
    }

    public function goles()
    {
        return $this->hasMany(Goles::class);
    }
}
