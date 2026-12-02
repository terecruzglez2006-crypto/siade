<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReciboController extends Controller
{
    public function index($cct = null)
    {
        $escuela = null;

        // Consulta base unida con localidades
        $query = DB::table('cat_escuelas')
                    ->leftJoin('cat_localidades', 'cat_escuelas.id_localidad', '=', 'cat_localidades.id_localidad')
                    ->select(
                        'cat_escuelas.*', 
                        'cat_escuelas.id_escuela as id', 
                        'cat_localidades.nom_loc as nombre_localidad'
                    );

        if ($cct) {
            $escuela = (clone $query)->where('cat_escuelas.cct', $cct)->first();
        }
        
        // Si no viene por CCT, tomamos la primera por defecto
        if (!$escuela) {
            $escuela = (clone $query)->first();
        }

        // Obtenemos todas las escuelas para llenar el menú desplegable de la vista
        $listaEscuelas = DB::table('cat_escuelas')
                            ->leftJoin('cat_localidades', 'cat_escuelas.id_localidad', '=', 'cat_localidades.id_localidad')
                            ->select(
                                'cat_escuelas.*', 
                                'cat_escuelas.id_escuela as id',
                                'cat_localidades.nom_loc as nombre_localidad'
                            )
                            ->get();

        return view('inventarios.recibo-entrega', compact('escuela', 'listaEscuelas'));
    }
}