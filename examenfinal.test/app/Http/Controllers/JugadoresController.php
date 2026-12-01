<?php

namespace App\Http\Controllers;

use App\Models\Jugadores;
use Cloudinary\Cloudinary;
use Illuminate\Http\Request;

class JugadoresController extends Controller
{ 
    public function apiIndex()
    {
        $jugadores = Jugadores::all();

       return response()->json($jugadores->load(['equipos']));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'cedula' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'posiscion' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|string|max:255',
            'equipo_id' => 'nullable|exists:equipos,id',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('imagen');

        $cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key' => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);

        $resultado = $cloudinary->uploadApi()->upload(
            $file->getRealPath(),
            [
                'folder' => 'equipo',
                'resource_type' => 'image',
            ]
        );

        $jugadores = Jugadores::create([
            'cedula' => $validated['cedula'],
            'nombre' => $validated['nombre'],
            'posiscion' => $validated['posiscion'],
            'fecha_nacimiento' => $validated['fecha_nacimiento'],
            'equipo_id' => $validated['equipo_id'] ?? null,
            'imagen_url' => $resultado['secure_url'],
            'imagen_public_id' => $resultado['public_id'],
        ]);

        return response()->json($jugadores->load('equipos'), 201);
    }

    public function apiStore(Request $request)
    {
        return $this->store($request);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Jugadores  $jugadores
     * @return \Illuminate\Http\Response
     */
    public function apiShow($id)
    {
        $jugadores = Jugadores::findOrFail($id);

        return response()->json($jugadores->load('equipos'));
    }

    public function apiUpdate(Request $request, $id)
    {
        $jugadores = Jugadores::findOrFail($id);

        $validated = $request->validate([
            'cedula' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'posiscion' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|string|max:255',
            'equipo_id' => 'nullable|exists:equipos,id',
        ]);

        $jugadores->update($validated);

        return response()->json($jugadores->fresh()->load('equipos'));
    }

    public function apiDestroy($id)
    {
        $jugadores = Jugadores::findOrFail($id);
        $jugadores->delete();

        return response()->json(['message' => 'jugador eliminado correctamente.']);
    }
}
