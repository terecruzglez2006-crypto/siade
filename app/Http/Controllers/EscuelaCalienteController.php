<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EscuelaCalienteController extends Controller
{
    public function index()
    {
        $escuelasCalientes = DB::table('escuelas_calientes')->get();
        return view('beneficiarios.calientes', compact('escuelasCalientes'));
    }

    public function paseLista($id)
    {
        $escuela = DB::table('escuelas_calientes')->where('id', $id)->first();

        if (!$escuela) {
            return redirect()->route('beneficiarios.calientes')->with('error', 'Escuela no encontrada.');
        }

        $alumnosReales = DB::table('cat_alumnos_calientes')
                            ->where('cct_escuela', $escuela->cct)
                            ->get();

        $alumnos = collect();

        foreach ($alumnosReales as $alum) {
            $alumnos->push($alum);
        }

        $conteoActual = $alumnos->count();
        $residuo = $conteoActual % 21;
        $totalFichasNecesarias = $conteoActual == 0 ? 21 : ($residuo == 0 ? 0 : 21 - $residuo);

        for ($i = 0; $i < $totalFichasNecesarias; $i++) {
            $alumnos->push((object)[
                'id_alumno' => null,
                'folio' => '',
                'grado' => '',
                'grupo' => '',
                'apo_part' => '',
                'ape_mat' => '',
                'nombres' => ''
            ]);
        }

        return view('beneficiarios.pase_caliente', compact('escuela', 'alumnos'));
    }

    public function guardarAlumnoModal(Request $request, $id)
    {
        $escuela = DB::table('escuelas_calientes')->where('id', $id)->first();
        if (!$escuela) {
            return back()->with('error', 'Escuela no encontrada.');
        }

        $idAlumno = $request->input('id_alumno');

        $data = [
            'cct_escuela' => $escuela->cct,
            'folio' => $request->input('folio'),
            'grado' => $request->input('grado'),
            'grupo' => $request->input('grupo'),
            'apo_part' => $request->input('apo_part'),
            'ape_mat' => $request->input('ape_mat'),
            'nombres' => $request->input('nombres'),
            'updated_at' => now(),
        ];

        if (!empty($idAlumno)) {
            DB::table('cat_alumnos_calientes')->where('id_alumno', $idAlumno)->update($data);
            $mensaje = '¡Alumno actualizado correctamente!';
        } else {
            $data['created_at'] = now();
            DB::table('cat_alumnos_calientes')->insert($data);
            $mensaje = '¡Nuevo alumno registrado con éxito!';
        }

        return back()->with('success', $mensaje);
    }

    public function eliminarAlumno($idAlumno)
    {
        DB::table('cat_alumnos_calientes')->where('id_alumno', $idAlumno)->delete();
        return back()->with('success', 'Alumno eliminado del padrón correctamente.');
    }

    public function vistaActa()
    {
        $escuelas = DB::table('escuelas_calientes')->orderBy('nom_escuela', 'asc')->get();
        return view('beneficiarios.acta_caliente', compact('escuelas'));
    }

    public function vistaActaIntegracion()
    {
        $escuelas = DB::table('escuelas_calientes')->orderBy('nom_escuela', 'asc')->get();
        return view('beneficiarios.acta_integracion', compact('escuelas'));
    }

    public function vistaActaSupervision()
    {
        $escuelas = DB::table('escuelas_calientes')->orderBy('nom_escuela', 'asc')->get();
        return view('beneficiarios.acta_supervision', compact('escuelas'));
    }

    public function vistaMinutaReunion()
    {
        $escuelas = DB::table('escuelas_calientes')->orderBy('nom_escuela', 'asc')->get();
        return view('beneficiarios.minuta_reunion', compact('escuelas'));
    }

    public function alumnos($id)
    {
        $escuela = DB::table('escuelas_calientes')->where('id', $id)->first();
        
        if (!$escuela) {
            return redirect()->route('beneficiarios.calientes')->with('error', 'Escuela no encontrada.');
        }

        $alumnos = DB::table('cat_alumnos_calientes')
                    ->where('cct_escuela', $escuela->cct)
                    ->orderBy('id_alumno', 'asc')
                    ->get();

        return view('beneficiarios.calientes_alumnos', compact('escuela', 'alumnos'));
    }

    public function storeAlumno(Request $request)
    {
        $request->validate([
            'escuela_id' => 'required',
            'nombres' => 'required|string|max:255',
            'apo_part' => 'required|string|max:255',
            'grado' => 'required|string|max:50',
            'grupo' => 'required|string|max:10',
        ]);

        $escuela = DB::table('escuelas_calientes')->where('id', $request->escuela_id)->first();
        if (!$escuela) {
            return back()->with('error', 'Escuela no encontrada.');
        }

        $data = [
            'cct_escuela' => $escuela->cct,
            'folio' => $request->folio ?? '',
            'grado' => mb_strtoupper($request->grado),
            'grupo' => mb_strtoupper($request->grupo),
            'apo_part' => mb_strtoupper($request->apo_part),
            'ape_mat' => mb_strtoupper($request->ape_mat ?? ''),
            'nombres' => mb_strtoupper($request->nombres),
            'updated_at' => now(),
        ];

        if ($request->filled('id_alumno')) {
            DB::table('cat_alumnos_calientes')->where('id_alumno', $request->id_alumno)->update($data);
            $mensaje = 'Datos del alumno actualizados correctamente.';
        } else {
            $data['created_at'] = now();
            DB::table('cat_alumnos_calientes')->insert($data);
            $mensaje = 'Alumno registrado correctamente en el padrón.';
        }

        // Actualizar contador de beneficiarios en la escuela
        $totalAlumnos = DB::table('cat_alumnos_calientes')->where('cct_escuela', $escuela->cct)->count();
        DB::table('escuelas_calientes')->where('id', $request->escuela_id)->update(['beneficiarios' => $totalAlumnos]);

        return redirect()->route('beneficiarios.calientes.alumnos', $request->escuela_id)
                         ->with('success', $mensaje);
    }

    public function destroyAlumno($id)
    {
        $alumno = DB::table('cat_alumnos_calientes')->where('id_alumno', $id)->first();
        
        if ($alumno) {
            $cct = $alumno->cct_escuela;
            DB::table('cat_alumnos_calientes')->where('id_alumno', $id)->delete();

            // Actualizar contador de beneficiarios
            $totalAlumnos = DB::table('cat_alumnos_calientes')->where('cct_escuela', $cct)->count();
            DB::table('escuelas_calientes')->where('cct', $cct)->update(['beneficiarios' => $totalAlumnos]);

            $escuela = DB::table('escuelas_calientes')->where('cct', $cct)->first();
            $escuelaId = $escuela ? $escuela->id : 1;

            return redirect()->route('beneficiarios.calientes.alumnos', $escuelaId)
                             ->with('success', 'Alumno eliminado del padrón exitosamente.');
        }

        return back()->with('error', 'No se pudo encontrar el alumno seleccionado.');
    }
}