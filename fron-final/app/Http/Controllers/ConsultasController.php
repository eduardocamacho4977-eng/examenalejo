<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipos;
use App\Models\Jugadores;


class ConsultasController extends Controller
{
    //
   public function consultas()
    {
         

        $equipo = Jugadores::find(3);
        return $equipo;

    
        //$jugador = Equipos::find(3);
        //return $jugador;

         
    }

}