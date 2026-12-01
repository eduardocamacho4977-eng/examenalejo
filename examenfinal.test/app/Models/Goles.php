<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goles extends Model
{
    use HasFactory;
    protected $fillable = [
        'minuto',
        'descripcion',
        'codigo', 
        'jugador_id',
    ];

    protected $guarded = [
        'urlFoto',
    ];

    public function jugadores()
    {
        return $this->belongsTo(Jugadores::class);
    }

}
