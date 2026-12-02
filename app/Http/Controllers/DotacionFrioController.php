<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DotacionFrioController extends Controller
{
    public function index()
    {
        // Consultamos los insumos fríos de la base de datos para que la variable $insumos exista
        $insumos = DB::table('inventario_items')->where('programa', 'Fríos')->get();
        
        return view('desayunos.frios', compact('insumos'));
    }
}