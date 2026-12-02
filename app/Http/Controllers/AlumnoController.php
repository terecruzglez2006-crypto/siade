<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlumnoController extends Controller
{
    // Muestra el listado de alumnos de una escuela específica
    public function index($idEscuela)
    {
        $escuela = DB::table('cat_escuelas')->where('id_escuela', $idEscuela)->first();

        if (!$escuela) {
            return redirect()->route('escuelas.frios')->with('error', 'Escuela no encontrada.');
        }

        $alumnos = DB::table('cat_alumnos')
                    ->where('id_escuela', $idEscuela)
                    ->get();

        return view('alumnos.index', compact('escuela', 'alumnos'));
    }

    // Guarda un nuevo alumno en la base de datos
    public function store(Request $request, $idEscuela)
    {
        $request->validate([
            'nombres'   => 'required|string|max:100',
            'ape_part'  => 'required|string|max:100', // <-- Corregido a ape_part
            'ape_mat'   => 'nullable|string|max:100',
            'grado'     => 'required|integer|min:1|max:6',
            'grupo'     => 'required|string|max:10',
        ]);

        DB::table('cat_alumnos')->insert([
            'id_escuela' => $idEscuela,
            'nombres'    => $request->nombres,
            'ape_part'   => $request->ape_part,   // <-- Corregido a ape_part
            'ape_mat'    => $request->ape_mat ?? '',
            'grado'      => $request->grado,
            'grupo'      => strtoupper($request->grupo),
            'activo'     => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('alumnos.index', $idEscuela)->with('success', 'Alumno registrado correctamente.');
    }

    // Actualiza los datos de un alumno
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombres'   => 'required|string|max:100',
            'ape_part'  => 'required|string|max:100', // <-- Corregido a ape_part
            'ape_mat'   => 'nullable|string|max:100',
            'grado'     => 'required|integer|min:1|max:6',
            'grupo'     => 'required|string|max:10',
        ]);

        $alumno = DB::table('cat_alumnos')->where('id_alumno', $id)->first();

        DB::table('cat_alumnos')->where('id_alumno', $id)->update([
            'nombres'    => $request->nombres,
            'ape_part'   => $request->ape_part,   // <-- Corregido a ape_part
            'ape_mat'    => $request->ape_mat ?? '',
            'grado'      => $request->grado,
            'grupo'      => strtoupper($request->grupo),
            'updated_at' => now(),
        ]);

        return redirect()->route('alumnos.index', $alumno->id_escuela)->with('success', 'Alumno actualizado correctamente.');
    }

    // Elimina al alumno de la base de datos
    public function destroy($id)
    {
        $alumno = DB::table('cat_alumnos')->where('id_alumno', $id)->first();
        $idEscuela = $alumno->id_escuela ?? null;

        DB::table('cat_alumnos')->where('id_alumno', $id)->delete();

        return redirect()->route('alumnos.index', $idEscuela)->with('success', 'Alumno eliminado de la base de datos.');
    }
}