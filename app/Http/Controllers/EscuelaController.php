<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscuelaController extends Controller
{
    public function index()
    {
        $escuelas = DB::table('cat_escuelas')
                    ->leftJoin('cat_localidades', 'cat_escuelas.id_localidad', '=', 'cat_localidades.id_localidad')
                    ->select(
                        'cat_escuelas.*',
                        'cat_localidades.nom_loc as nombre_localidad'
                    )
                    ->get();

        return view('escuelas.index', compact('escuelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cct'           => 'required|string|max:50|unique:cat_escuelas,cct',
            'niv_edu'       => 'required|string|max:100',
            'nom_escuela'   => 'required|string|max:255',
            'id_localidad'  => 'nullable|integer',
            'ruta'          => 'nullable|string|max:100',
            'modalidad'     => 'required|string|max:100',
            'beneficiarios' => 'required|integer|min:0',
            'turno'         => 'required|string|max:50',
            'latitud'       => 'nullable|string|max:50',
            'longitud'      => 'nullable|string|max:50',
        ]);

        DB::table('cat_escuelas')->insert([
            'cct'           => $request->cct,
            'niv_edu'       => $request->niv_edu,
            'nom_escuela'   => $request->nom_escuela,
            'id_localidad'  => $request->id_localidad ?? 1,
            'ruta'          => $request->ruta,
            'modalidad'     => $request->modalidad,
            'beneficiarios' => $request->beneficiarios,
            'turno'         => $request->turno,
            'latitud'       => $request->latitud,
            'longitud'      => $request->longitud,
        ]);

        return redirect()->route('escuelas.index')->with('success', 'Escuela registrada correctamente.');
    }

    public function edit($id)
    {
        $escuela = DB::table('cat_escuelas')->where('id_escuela', $id)->first();

        if (!$escuela) {
            return redirect()->route('escuelas.index')->with('error', 'Escuela no encontrada.');
        }

        return view('escuelas.edit', compact('escuela'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'cct'           => 'required|string|max:50|unique:cat_escuelas,cct,' . $id . ',id_escuela',
            'niv_edu'       => 'required|string|max:100',
            'nom_escuela'   => 'required|string|max:255',
            'id_localidad'  => 'nullable|integer',
            'ruta'          => 'nullable|string|max:100',
            'modalidad'     => 'required|string|max:100',
            'beneficiarios' => 'required|integer|min:0',
            'turno'         => 'required|string|max:50',
            'latitud'       => 'nullable|string|max:50',
            'longitud'      => 'nullable|string|max:50',
        ]);

        DB::table('cat_escuelas')
            ->where('id_escuela', $id)
            ->update([
                'cct'           => $request->cct,
                'niv_edu'       => $request->niv_edu,
                'nom_escuela'   => $request->nom_escuela,
                'id_localidad'  => $request->id_localidad ?? 1,
                'ruta'          => $request->ruta,
                'modalidad'     => $request->modalidad,
                'beneficiarios' => $request->beneficiarios,
                'turno'         => $request->turno,
                'latitud'       => $request->latitud,
                'longitud'      => $request->longitud,
            ]);

        return redirect()->route('escuelas.index')->with('success', 'Escuela actualizada correctamente.');
    }

    public function destroy($id)
    {
        DB::table('cat_escuelas')->where('id_escuela', $id)->delete();

        return redirect()->route('escuelas.index')->with('success', 'Escuela eliminada de la base de datos.');
    }

    public function beneficiariosIndex()
    {
        $totalFrios = DB::table('cat_escuelas')->where('modalidad', 'LIKE', '%frío%')->count();
        $totalCalientes = DB::table('cat_escuelas')->where('modalidad', 'LIKE', '%caliente%')->count();

        return view('escuelas.beneficiarios', compact('totalFrios', 'totalCalientes'));
    }

    public function frios()
    {
        $escuelas = DB::table('cat_escuelas')->where('modalidad', 'LIKE', '%frío%')->get();
        return view('escuelas.frios', compact('escuelas'));
    }

    public function consumo($cct = null)
    {
        $escuela = null;
        $alumnosDb = [];
        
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
        
        if (!$escuela) {
            $escuela = (clone $query)->where('cat_escuelas.modalidad', 'LIKE', '%frío%')->first();
        }

        if ($escuela) {
            $alumnosDb = DB::table('cat_alumnos')
                            ->where('id_escuela', $escuela->id_escuela)
                            ->where('activo', 1)
                            ->get()
                            ->map(function($alumno) {
                                return [
                                    'grado' => $alumno->grado,
                                    'grupo' => $alumno->grupo,
                                    // Corregido estrictamente de apo_part a ape_part
                                    'nombre' => trim("{$alumno->nombres} {$alumno->ape_part} {$alumno->ape_mat}")
                                ];
                            })->toArray();
                            
            $escuela->beneficiarios = count($alumnosDb); 
        }

        if (!$escuela) {
            $escuela = (object)[
                'id_escuela' => 1,
                'cct' => '15KJN0273I',
                'nom_escuela' => 'VICENTE GUERRERO',
                'municipio' => 'ALMOLOYA DE JUÁREZ',
                'nombre_localidad' => 'Cabecera Municipal',
                'beneficiarios' => 8,
            ];
            $alumnosDb = [];
        }

        return view('inventarios.consumo', compact('escuela', 'alumnosDb'));
    }
}