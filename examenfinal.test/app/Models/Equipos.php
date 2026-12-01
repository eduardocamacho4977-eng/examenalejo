<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipos extends Model
{
    use HasFactory;

     protected $fillable = [
        'nombre',
        'estadio',
        'ciudad',

    ];

    public function jugadores()
    {
        return $this->hasMany(Jugadores::class);
    }

}
