<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function index()
    {
        // Consultamos directo de la tabla inventario_items
        $totalLotes = DB::table('inventario_items')->count();
        $totalUnidades = DB::table('inventario_items')->sum('cant_disponible') ?? 850;
        
        return view('inventario.index', compact('totalLotes', 'totalUnidades'));
    }

    public function frios()
    {
        // Consultamos los registros fríos directo de la tabla
        $insumos = DB::table('inventario_items')->where('programa', 'Fríos')->get();
        
        return view('inventario.frios', compact('insumos'));
    }

    public function update(Request $request, $id_lote)
{
    $datosActualizar = [
        'nombre_producto' => $request->nombre_producto,
        'lote' => $request->lote,
        'cant_disponible' => $request->cant_disponible,
        'fec_caduca' => $request->fec_caduca,
    ];

    // Si subiste una imagen nueva por el explorador
    if ($request->hasFile('imagen_producto')) {
        $file = $request->file('imagen_producto');
        $nombreImagen = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('img'), $nombreImagen);
        
        // Guardamos el nombre de la nueva imagen en la base de datos
        $datosActualizar['imagen'] = $nombreImagen;
    }

    DB::table('inventario_items')->where('id_lote', $id_lote)->update($datosActualizar);

    return redirect()->route('inventario.frios')->with('success', 'Insumo e imagen actualizados con éxito.');
}

    public function store(Request $request)
{
    // Preparamos los datos básicos del nuevo insumo
    $datosNuevo = [
        'programa' => $request->programa,
        'clave_producto' => $request->clave_producto,
        'nombre_producto' => $request->nombre_producto,
        'lote' => $request->lote,
        'fec_entrada' => now(),
        'fec_caduca' => $request->fec_caduca,
        'cant_inicial' => $request->cant_disponible,
        'cant_disponible' => $request->cant_disponible,
        'unidad_medida' => $request->unidad_medida,
        'estado' => 'Óptimo',
        'imagen' => null // Valor por defecto si no sube nada
    ];

    // Si seleccionaste una imagen de tus archivos al registrar
    if ($request->hasFile('imagen_producto')) {
        $file = $request->file('imagen_producto');
        $nombreImagen = time() . '_' . $file->getClientOriginalName();
        // Movemos la imagen a la carpeta public/img/
        $file->move(public_path('img'), $nombreImagen);
        
        // Guardamos el nombre del archivo en el array para la BD
        $datosNuevo['imagen'] = $nombreImagen;
    }

    // Insertamos en MySQL
    DB::table('inventario_items')->insert($datosNuevo);

    return redirect()->route('inventario.frios')->with('success', 'Insumo registrado correctamente con su imagen.');
}

    public function destroy($id_lote)
{
    DB::table('inventario_items')->where('id_lote', $id_lote)->delete();

    return redirect()->route('inventario.frios')->with('success', 'Insumo eliminado correctamente.');
}
}