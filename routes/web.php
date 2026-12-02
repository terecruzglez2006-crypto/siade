<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EscuelaController;

// Ruta para el Padrón de Escuelas Frías
Route::get('/escuelas/frios', [EscuelaController::class, 'frios'])->name('escuelas.frios');

// Ruta para el Registro Diario de Consumo (recibe el CCT opcional)
Route::get('/inventarios/registro-consumo/{cct?}', [EscuelaController::class, 'consumo'])->name('inventarios.consumo');

// Ruta principal / Inicio
Route::get('/', function () {
    return view('welcome');
});

// Rutas por módulo
Route::get('/escuelas', [EscuelaController::class, 'index'])->name('escuelas.index');
Route::post('/escuelas', [EscuelaController::class, 'store'])->name('escuelas.store');
Route::put('/escuelas/{id}', [EscuelaController::class, 'update'])->name('escuelas.update');
Route::delete('/escuelas/{id}', [EscuelaController::class, 'destroy'])->name('escuelas.destroy');
Route::get('/desayunos-frios/padron', [EscuelaController::class, 'frios'])->name('escuelas.frios');
Route::get('/beneficiarios', [EscuelaController::class, 'beneficiariosIndex'])->name('escuelas.beneficiarios');


use Illuminate\Http\Request;

Route::post('/cambiar-rol', function (Request $request) {
    session(['rol_activo' => $request->rol]);
    return back();
})->name('cambiar.rol');


use App\Http\Controllers\DotacionFrioController;

Route::get('/desayunos-frios/dotaciones', [DotacionFrioController::class, 'index'])->name('dotaciones.frios');


use App\Http\Controllers\InventarioController;

Route::get('/inventario', [InventarioController::class, 'index'])->name('inventario.index');
Route::get('/inventario/frios', [InventarioController::class, 'frios'])->name('inventario.frios');
Route::put('/inventario/frios/{id}', [InventarioController::class, 'update'])->name('inventario.update');
Route::post('/inventario/frios', [InventarioController::class, 'store'])->name('inventario.store');
Route::delete('/inventario/frios/{id_lote}', [InventarioController::class, 'destroy'])->name('inventario.destroy');

use App\Http\Controllers\EscuelaCalienteController;

Route::get('/beneficiarios/calientes', [EscuelaCalienteController::class, 'index'])->name('beneficiarios.calientes');
Route::get('/beneficiarios/calientes/{id}/pase', [EscuelaCalienteController::class, 'paseLista'])->name('beneficiarios.calientes.pase');
Route::post('/beneficiarios/calientes/{id}/guardar', [EscuelaCalienteController::class, 'guardarAlumnos'])->name('beneficiarios.calientes.guardar');
Route::delete('/beneficiarios/calientes/alumno/{idAlumno}', [EscuelaCalienteController::class, 'eliminarAlumno'])->name('beneficiarios.calientes.alumno.destroy');
Route::get('/beneficiarios/calientes/{id}/pase', [EscuelaCalienteController::class, 'paseLista'])->name('beneficiarios.calientes.pase');
Route::post('/beneficiarios/calientes/{id}/alumno/guardar', [EscuelaCalienteController::class, 'guardarAlumnoModal'])->name('beneficiarios.calientes.alumno.guardar');
Route::delete('/beneficiarios/calientes/alumno/{idAlumno}', [EscuelaCalienteController::class, 'eliminarAlumno'])->name('beneficiarios.calientes.alumno.destroy');
// Ruta para el Acta de Inicio y/o Cierre
Route::get('/beneficiarios/calientes/acta', [EscuelaCalienteController::class, 'vistaActa'])->name('beneficiarios.calientes.acta');
// Ruta para el Acta de Integración del Comité
Route::get('/beneficiarios/calientes/acta-integracion', [EscuelaCalienteController::class, 'vistaActaIntegracion'])->name('beneficiarios.calientes.acta_integracion');
Route::get('/beneficiarios/calientes/acta-supervision', [EscuelaCalienteController::class, 'vistaActaSupervision'])->name('beneficiarios.calientes.acta_supervision');
Route::get('/beneficiarios/calientes/minuta-reunion', [EscuelaCalienteController::class, 'vistaMinutaReunion'])->name('beneficiarios.calientes.minuta_reunion');
Route::get('/beneficiarios/calientes/{id}/alumnos', [EscuelaCalienteController::class, 'alumnos'])->name('beneficiarios.calientes.alumnos');
Route::post('/beneficiarios/calientes/alumnos/store', [EscuelaCalienteController::class, 'storeAlumno'])->name('beneficiarios.calientes.alumnos.store');
Route::delete('/beneficiarios/calientes/alumnos/{id}', [EscuelaCalienteController::class, 'destroyAlumno'])->name('beneficiarios.calientes.alumnos.destroy');



use App\Http\Controllers\MenuCalienteController;

Route::get('/menus/calientes', [MenuCalienteController::class, 'index'])->name('menus.calientes');

use App\Http\Controllers\IncidenciaController;

Route::get('/incidencias', [IncidenciaController::class, 'index'])->name('incidencias.index');
Route::post('/incidencias', [IncidenciaController::class, 'store'])->name('incidencias.store');

use App\Http\Controllers\ReciboController;

Route::get('/inventarios/recibo-entrega', [ReciboController::class, 'index'])->name('recibo.entrega');


use App\Http\Controllers\InventarioCalienteController;

Route::get('/inventarios/calientes', [InventarioCalienteController::class, 'index'])->name('inventarios.calientes');
Route::post('/inventarios/calientes', [InventarioCalienteController::class, 'store'])->name('inventarios.calientes.store');
Route::put('/inventarios/calientes/{id}', [InventarioCalienteController::class, 'update'])->name('inventarios.calientes.update');
Route::delete('/inventarios/calientes/{id}', [InventarioCalienteController::class, 'destroy'])->name('inventarios.calientes.destroy');


use App\Http\Controllers\ConsumoController;

Route::get('/inventarios/registro-consumo', [ConsumoController::class, 'index'])->name('inventarios.consumo');
Route::get('/inventarios/registro-consumo/{cct?}', [ConsumoController::class, 'index'])->name('inventarios.consumo');
// Rutas para gestionar alumnos desde la vista de consumo
Route::post('/inventarios/alumnos/guardar', [ConsumoController::class, 'guardarAlumno'])->name('alumnos.guardar');
Route::delete('/inventarios/alumnos/eliminar/{id}', [ConsumoController::class, 'eliminarAlumno'])->name('alumnos.eliminar');

use App\Http\Controllers\AuthController;

// Rutas de autenticación corregidas con Route::
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/cambiar-rol', [AuthController::class, 'cambiarRolRapido'])->name('cambiar.rol');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/cambiar-rol', [AuthController::class, 'cambiarRolRapido'])->name('cambiar.rol');



use App\Http\Controllers\AlumnoController;

// Rutas para el manejo del listado de alumnos de una escuela
Route::get('/escuelas/{id}/alumnos', [AlumnoController::class, 'index'])->name('alumnos.index');
Route::post('/escuelas/{id}/alumnos', [AlumnoController::class, 'store'])->name('alumnos.store');
Route::put('/alumnos/{id}', [AlumnoController::class, 'update'])->name('alumnos.update');
Route::delete('/alumnos/{id}', [AlumnoController::class, 'destroy'])->name('alumnos.destroy');

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ChatbotController;

// 1. Ruta para el Dashboard con las gráficas
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// 2. Ruta para el Chatbot (¡Asegúrate de que lleve el ->name('chatbot.responder') al final!)
Route::post('/chatbot/responder', [ChatbotController::class, 'responder'])->name('chatbot.responder');