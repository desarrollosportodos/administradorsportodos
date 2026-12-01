<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Servicios\Apiservice;
use Illuminate\Http\Request;

class EquiposController extends Controller
{
    public function index()
    {
        $listado = Apiservice::request('sportodos/equipos/buscar', []);
        $usuarios = Apiservice::request('usuarios/all', []);
        $listado = collect($listado)->filter(fn ($item) => is_array($item) && isset($item['equipo_id']))->values()->all();
        $usuarios = collect($usuarios)->filter(fn ($item) => is_array($item) && isset($item['user_id']))->values()->all();
        $asideactual = 9;

        return view('admin.equipos.home', compact('listado', 'usuarios', 'asideactual'));
    }

    public function cambiarDueno($id, Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'integer'],
        ]);

        $response = Apiservice::request(
            'sportodos/equipos/'.$id.'/dueno',
            ['user_id' => $request->input('user_id')],
            1
        );

        if (!empty($response['error']) || isset($response['_status']) || empty($response['message']) || empty($response['equipo'])) {
            return redirect()->route('equipos')->with(
                'error',
                $response['message'] ?? $response['error'] ?? 'No se pudo cambiar el dueño del equipo.'
            );
        }

        return redirect()->route('equipos')->with('mensaje', 'Dueño del equipo actualizado correctamente.');
    }
}
