<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GolesController extends Controller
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
        $goles = $this->fetchDataFromApi($url . '/v1/goles');

        return view('goles.index', compact('goles'));
    }

    public function create()
    {
        $url = env('URL_SERVER_API');
        $jugadores = $this->fetchDataFromApi($url . '/v1/jugadores');
       
        return view('goles.create', compact('jugadores'));
    }

    public function store(Request $request)
    {      
        $request->validate([
            'minuto' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'codigo' => 'required|string|max:255',
            'jugador_id' => 'nullable|integer',
        ]);
        $url = env('URL_SERVER_API');
        Http::post(rtrim($url, '/') . '/v1/goles', $request->only([
            'minuto',
            'descripcion',
            'codigo',
            'jugador_id',
        ]))->throw();

        return redirect()->route('goles.index')->with('success', 'gol creada correctamente.');
    }

    public function show($id)
    {
        $url = env('URL_SERVER_API');
        $goles = $this->fetchDataFromApi($url . '/v1/goles/' . $id);

        return view('goles.show', compact('goles'));
    }

    public function edit($id)
    {
        $url = env('URL_SERVER_API');
        $goles = $this->fetchDataFromApi($url . '/v1/goles/' . $id);
        $jugadores = $this->fetchDataFromApi($url . '/v1/jugadores');
        
        return view('goles.edit', compact('goles', 'jugadores'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'minuto' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'codigo' => 'required|string|max:255',          
            'jugador_id' => 'nullable|integer',
        ]);

        $url = env('URL_SERVER_API');
        Http::put($url . '/v1/goles/' . $id, $request->only([
            'minuto',
            'descripcion',
            'codigo',          
            'jugador_id',
        ]))->throw();

        return redirect()->route('goles.index')->with('success', 'goles actualizado correctamente.');
    }

    public function destroy($id)
    {
        $url = env('URL_SERVER_API');
        $response = Http::delete($url . '/v1/goles/' . $id);

        if ($response->status() === 404) {
            return redirect()->route('goles.index')
                ->with('error', 'El goles no existe o ya fue eliminado.');
        }

        $response->throw();

        return redirect()->route('goles.index')->with('success', 'goles eliminado correctamente.');
    }
}
