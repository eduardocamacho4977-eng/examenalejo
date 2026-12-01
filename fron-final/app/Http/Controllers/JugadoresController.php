<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class JugadoresController extends Controller
{
    
    private function fetchDataFromApi(string $url): array
    {
        $response = Http::get($url);
        $response->throw();

        $data = $response->json();
        return is_array($data) ? $data : [];
    }

    public function index()
    {
        $url = env('URL_SERVER_API');
        $jugadores = $this->fetchDataFromApi($url . '/v1/jugadores');

        return view('jugadores.index', compact('jugadores'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $equipos = $this->fetchDataFromApi($url . '/v1/equipos');
       
        return view('jugadores.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cedula' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'posiscion' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|date',
            'equipo_id' => 'nullable|integer',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $file = $request->file('imagen');
        unset($validated['imagen']);

        $url = env('URL_SERVER_API');
        if ($file) {
            $response = Http::attach(
                'imagen',
                file_get_contents($file->getRealPath()),
                $file->getClientOriginalName()
            )->post($url . '/v1/jugadores', $validated);
        } else {
            $response = Http::post($url . '/v1/jugadores', $validated);
        }
        if (!$response->successful()) {
            return back()->withInput()->withErrors(
                $response->json('errors') ?: ['api' => 'No se pudo crear el jugador. Revisa los datos e inténtalo nuevamente.']
            );
        }

        return redirect()->route('jugadores.index')->with('success', 'Jugador creado correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $jugador = $this->fetchDataFromApi($url . '/v1/jugadores/' . $id);

        return view('jugadores.show', compact('jugador'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $jugador = $this->fetchDataFromApi($url . '/v1/jugadores/' . $id);
        $equipos = $this->fetchDataFromApi($url . '/v1/equipos');
        
        return view('jugadores.edit', compact('jugador', 'equipos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'cedula' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'posiscion' => 'required|string|max:255',
            'fecha_nacimiento' => 'required|string|max:255',
            'equipo_id' => 'nullable|integer',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/jugadores/' . $id, $request->only([
            'cedula',
            'nombre',
            'posiscion',
            'fecha_nacimiento',
            'equipo_id',
        ]))->throw();

        return redirect()->route('jugadores.index')->with('success', 'jugador actualizado correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        $response = Http::delete($url . '/v1/jugadores/' . $id);

        if ($response->status() === 404) {
            return redirect()->route('jugadores.index')
                ->with('error', 'El jugador no existe o ya fue eliminado.');
        }

        $response->throw();

        return redirect()->route('jugadores.index')->with('success', 'jugador eliminado correctamente.');
    }
}
