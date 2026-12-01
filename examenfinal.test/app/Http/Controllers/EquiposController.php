<?php

namespace App\Http\Controllers;

use App\Models\Equipos;
use Illuminate\Http\Request;

class EquiposController extends Controller
{
    public function apiIndex()
    {
        $equipos = Equipos::all();

        return response()->json($equipos);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'estadio' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
        ]);

        $equipos = Equipos::create($validated);

        return response()->json($equipos, 201);
    }

    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function apiShow($id)
    {
        $equipos = Equipos::findOrFail($id);

        return response()->json($equipos);
    }

    public function apiUpdate(Request $request, $id)
    {
        $equipos = Equipos::findOrFail($id);

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'estadio' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
        ]);

        $equipos->update($validated);

        return response()->json($equipos->fresh());
    }

    public function apiDestroy($id)
    {
        $equipos = Equipos::findOrFail($id);
        $equipos->delete();

        return response()->json(['message' => 'equipos eliminado correctamente.']);
    }
}
