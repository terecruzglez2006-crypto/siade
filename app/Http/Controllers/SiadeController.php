<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Escuela;
use App\Models\Inventario;

class SiadeController extends Controller
{
    public function index()
    {
        $escuelas = Escuela::all();
        $inventario = Inventario::all(); // Consultamos los insumos del inventario

        // Pasamos ambas variables a la vista
        return view('siade.dashboard', compact('escuelas', 'inventario'));
    }
}