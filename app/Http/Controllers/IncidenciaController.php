<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncidenciaController extends Controller
{
    public function index()
    {
        // Consultamos las incidencias registradas en la base de datos ordenadas de la más reciente
        $incidencias = DB::table('incidencias')->orderBy('id', 'desc')->get();
        
        return view('incidencias.index', compact('incidencias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plantel' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'descripcion' => 'required|string',
        ]);

        // Insertamos la nueva incidencia en MySQL
        DB::table('incidencias')->insert([
            'plantel' => $request->plantel,
            'tipo' => $request->tipo,
            'descripcion' => $request->descripcion,
            'estatus' => 'En Proceso',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('incidencias.index')->with('success', 'Incidencia registrada con éxito.');
    }
}