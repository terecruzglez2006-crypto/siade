<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioCalienteController extends Controller
{
    public function index()
    {
        $insumos = DB::table('inventario_calientes')->orderBy('id', 'asc')->get();
        return view('inventarios.calientes', compact('insumos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string|max:50',
            'nombre' => 'required|string|max:255',
            'lote' => 'required|string|max:100',
            'caducidad' => 'required|string|max:50',
            'stock' => 'required|integer|min:0', // <-- Mínimo 0 para evitar negativos
            'unidad' => 'required|string|max:100',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'stock.min' => '¡Ey! Estás colocando una cantidad errónea. El stock no puede ser un número negativo.',
            'stock.integer' => 'El stock debe ser un número entero válido.',
        ]);

        $nombreImagen = 'frijoles.jpg';

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreImagen = time() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('img'), $nombreImagen);
        }

        DB::table('inventario_calientes')->insert([
            'codigo' => $request->codigo,
            'nombre' => mb_strtoupper($request->nombre),
            'lote' => $request->lote,
            'caducidad' => $request->caducidad,
            'stock' => $request->stock,
            'unidad' => $request->unidad,
            'imagen' => $nombreImagen,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('inventarios.calientes')->with('success', 'Insumo registrado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'codigo' => 'required|string|max:50',
            'nombre' => 'required|string|max:255',
            'lote' => 'required|string|max:100',
            'caducidad' => 'required|string|max:50',
            'stock' => 'required|integer|min:0', // <-- Mínimo 0
            'unidad' => 'required|string|max:100',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'stock.min' => '¡Ey! Estás colocando una cantidad errónea. El stock no puede ser un número negativo.',
            'stock.integer' => 'El stock debe ser un número entero válido.',
        ]);

        $data = [
            'codigo' => $request->codigo,
            'nombre' => mb_strtoupper($request->nombre),
            'lote' => $request->lote,
            'caducidad' => $request->caducidad,
            'stock' => $request->stock,
            'unidad' => $request->unidad,
            'updated_at' => now(),
        ];

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreImagen = time() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('img'), $nombreImagen);
            $data['imagen'] = $nombreImagen;
        }

        DB::table('inventario_calientes')->where('id', $id)->update($data);

        return redirect()->route('inventarios.calientes')->with('success', 'Insumo actualizado correctamente.');
    }

    public function destroy($id)
    {
        DB::table('inventario_calientes')->where('id', $id)->delete();
        return redirect()->route('inventarios.calientes')->with('success', 'Insumo eliminado del catálogo.');
    }
}