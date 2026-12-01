<?php

namespace App\Http\Controllers;

use App\Models\Goles;
use Illuminate\Http\Request;

class GolesController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */
    public function apiIndex()
    {
        $goles = Goles::all();

        return response()->json($goles->load(['jugadores']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'minuto' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'codigo' => 'required|string|max:30',
            'jugador_id' => 'nullable|exists:jugadores,id',
        ]);

        $goles = Goles::create($validated);

        return response()->json($goles->load(['jugadores']), 201);
    }

    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Goles  $goles
     * @return \Illuminate\Http\Response
     */
    public function apiShow($id)
    {
        $goles = Goles::findOrFail($id);

        return response()->json($goles->load(['jugadores']));
    }

    public function apiUpdate(Request $request, $id)
    {
        $goles = Goles::findOrFail($id);

        $validated = $request->validate([
            'minuto' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'codigo' => 'required|string|max:30',
            'jugador_id' => 'nullable|exists:jugadores,id',
        ]);

        $goles->update($validated);

        return response()->json($goles->fresh()->load(['jugadores']));
    }

    public function apiDestroy($id)
    {
        $goles = Goles::findOrFail($id);
        $goles->delete();

        return response()->json(['message' => 'GOL eliminado correctamente.']);
    }
}
