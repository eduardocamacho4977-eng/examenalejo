<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EquiposController extends Controller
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
        $equipos = $this->fetchDataFromApi($url . '/v1/equipos');

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        return view('equipos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estadio' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
        ]);
        $url = env('URL_SERVER_API');
        Http::post(rtrim($url, '/') . '/v1/equipos', $request->only([
            'nombre',
            'estadio',
            'ciudad',
        ]))->throw();

        return redirect()->route('equipos.index')->with('success', 'equipo creado correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $equipos= $this->fetchDataFromApi($url . '/v1/equipos/' . $id);

        return view('equipos.show', compact('equipos'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $equipos = $this->fetchDataFromApi($url . '/v1/equipos/' . $id);
        
        return view('equipos.edit', compact('equipos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'estadio' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/equipos/' . $id, $request->only([
            'nombre',
            'estadio',
            'ciudad',
        ]))->throw();

        return redirect()->route('equipos.index')->with('success', 'equipo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        Http::delete($url . '/v1/equipos/' . $id)->throw();

        return redirect()->route('equipos.index')->with('success', 'equipo eliminado correctamente.');
    }
}
