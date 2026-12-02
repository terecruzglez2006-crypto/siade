<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsumoController extends Controller
{
    public function index($cct = null)
    {
        $escuela = null;
        $alumnosDb = [];
        
        // 1. OBTENEMOS TODAS LAS ESCUELAS PARA EL SELECTOR SUPERIOR DE LA VISTA
        $listaEscuelas = DB::table('cat_escuelas')->orderBy('nom_escuela', 'ASC')->get();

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
        
        if (!$escuela && count($listaEscuelas) > 0) {
            $escuela = (clone $query)->where('cat_escuelas.id_escuela', $listaEscuelas[0]->id_escuela)->first();
        }

        // Buscamos los alumnos reales con ape_part, ape_mat y nombres correctos
        if ($escuela) {
            $alumnosDb = DB::table('cat_alumnos')
                            ->where('id_escuela', $escuela->id_escuela)
                            ->where('activo', 1)
                            ->get()
                            ->map(function($alumno) {
                                return [
                                    'id_alumno' => $alumno->id_alumno,
                                    'grado'     => $alumno->grado ?? '1',
                                    'grupo'     => $alumno->grupo ?? 'A',
                                    'nombres'   => $alumno->nombres ?? '',
                                    'ape_part'  => $alumno->ape_part ?? '',
                                    'ape_mat'   => $alumno->ape_mat ?? '',
                                    'nombre'    => trim(($alumno->nombres ?? '') . ' ' . ($alumno->ape_part ?? '') . ' ' . ($alumno->ape_mat ?? ''))
                                ];
                            })->toArray();
        }

        // Respaldo por si no encuentra la escuela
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

        // Si la escuela no tiene alumnos registrados, aseguramos que refleje el número de beneficiarios reales de la tabla cat_escuelas
        if (count($alumnosDb) === 0 && isset($escuela->beneficiarios) && $escuela->beneficiarios > 0) {
            $escuela->matricula_efectiva = $escuela->beneficiarios;
        } else {
            $escuela->matricula_efectiva = count($alumnosDb);
        }

        // ¡IMPORTANTE! Pasamos $listaEscuelas en el compact para que el select funcione perfecto
        return view('inventarios.consumo', compact('escuela', 'alumnosDb', 'listaEscuelas'));
    }

    // Método para Guardar o Actualizar Alumno a prueba de errores
    public function guardarAlumno(Request $request)
    {
        try {
            $request->validate([
                'id_escuela' => 'required',
                'grado'      => 'required',
                'grupo'      => 'required',
                'nombres'    => 'required',
            ]);

            $idAlumno = $request->input('id_alumno');
            
            // Limpiamos de acentos y caracteres raros para evitar conflictos con MySQL UTF-8
            $nombres  = strtoupper(preg_replace('/[^A-Za-z0-9\s]/', '', $request->nombres ?? ''));
            $apePart  = strtoupper(preg_replace('/[^A-Za-z0-9\s]/', '', $request->ape_part ?? ''));
            $apeMat   = strtoupper(preg_replace('/[^A-Za-z0-9\s]/', '', $request->ape_mat ?? ''));
            
            // Limpiamos el grado de símbolos como "°" para que quede solo el número (ej. "2")
            $grado    = preg_replace('/[^0-9]/', '', $request->grado ?? '1');
            $grupo    = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $request->grupo ?? 'A'));

            // Matrícula 100% limpia y segura sin caracteres especiales
            $matriculaGen = strtoupper(substr($apePart, 0, 2) . substr($apeMat, 0, 2) . substr($nombres, 0, 2) . $grado . $grupo . rand(10, 99));

            $datos = [
                'id_escuela' => $request->id_escuela,
                'matricula'  => $request->matricula ?? $matriculaGen, 
                'nombres'    => $nombres,
                'ape_part'   => $apePart,
                'ape_mat'    => $apeMat,
                'grado'      => $grado,
                'grupo'      => $grupo,
                'activo'     => 1
            ];

            if (!empty($idAlumno) && $idAlumno !== 'null' && $idAlumno !== 'undefined') {
                DB::table('cat_alumnos')->where('id_alumno', $idAlumno)->update($datos);
            } else {
                $idAlumno = DB::table('cat_alumnos')->insertGetId($datos);
            }

            return response()->json([
                'success'   => true,
                'id_alumno' => $idAlumno,
                'message'   => 'Alumno guardado correctamente.'
            ]);

        } catch (\Exception $e) {
            $rawMessage = $e->getMessage();
            $cleanMessage = function_exists('utf8_encode') ? utf8_encode($rawMessage) : mb_convert_encoding($rawMessage, 'UTF-8', 'UTF-8');

            return response()->json([
                'success' => false,
                'error'   => $cleanMessage
            ], 500);
        }
    }

    // Método para Eliminar Alumno
    public function eliminarAlumno($id)
    {
        try {
            DB::table('cat_alumnos')->where('id_alumno', $id)->delete();

            return response()->json([
                'success' => true,
                'message' => 'Alumno eliminado correctamente.'
            ]);
        } catch (\Exception $e) {
            $rawMessage = $e->getMessage();
            $cleanMessage = function_exists('utf8_encode') ? utf8_encode($rawMessage) : mb_convert_encoding($rawMessage, 'UTF-8', 'UTF-8');

            return response()->json([
                'success' => false,
                'error'   => $cleanMessage
            ], 500);
        }
    }
}