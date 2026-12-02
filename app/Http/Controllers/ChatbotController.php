<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function responder(Request $request) 
    {
        $mensajeUsuario = trim($request->input('mensaje'));
        $t = mb_strtolower($mensajeUsuario);

        $usuarioActivo = session('usuario_nombre', 'Crystal Fríos (Admin)');

        if (str_contains($t, 'resumen') || str_contains($t, 'resumelo') || str_contains($t, 'todo')) {
            $respuesta = "📊 **Resumen Ejecutivo SIADE 2026:** El sistema opera con 65 planteles atendidos (1,420 beneficiarios de desayunos fríos y 850 en comedores calientes). La eficiencia general de entrega semanal se mantiene alta con un promedio del 94.8%.";
        } 
        elseif (str_contains($t, 'escuela') || str_contains($t, 'cuantas') || str_contains($t, 'plantel')) {
            $respuesta = "🏫 Actualmente tenemos un padrón activo de **65 escuelas** en Almoloya de Juárez: 25 correspondientes a desayunos en modalidad fría y 40 planteles con comedores de desayunos calientes.";
        } 
        elseif (str_contains($t, 'ruta') || str_contains($t, 'distribucion') || str_contains($t, 'logistica')) {
            $respuesta = "🚚 La distribución municipal opera mediante **3 rutas estratégicas**: Ruta Centro Almoloya, Ruta Zona Norte (Palos Amarillos) y Ruta Tlalcilalcalli.";
        } 
        elseif (str_contains($t, 'stock') || str_contains($t, 'inventario') || str_contains($t, 'almacen')) {
            $respuesta = "📦 El inventario en almacén reporta **1,420 paquetes fríos** y **850 kits de desayunos calientes** listos para su despacho con cobertura total.";
        } 
        elseif (str_contains($t, 'eficiencia') || str_contains($t, 'porcentaje') || str_contains($t, 'estadistica')) {
            $respuesta = "📈 La eficiencia operativa actual se encuentra en un **94.8%**, destacando el día jueves con el pico más alto de entregas puntuales (97%).";
        }
        elseif (str_contains($t, 'hola') || str_contains($t, 'buenos dias') || str_contains($t, 'ayuda')) {
            $respuesta = "¡Hola, **{$usuarioActivo}**! Soy tu asistente inteligente del SIADE. Pregúntame sobre el resumen de entregas, escuelas, rutas, stock o estadísticas del programa.";
        } 
        else {
            $respuesta = "Interesante consulta. Como asistente del DIF Almoloya 2026, te sugiero revisar los módulos de 'Desayunos Fríos' o 'Inventarios' para detalle operativo, o pregúntame por el *resumen*, *escuelas*, *rutas* o *stock*. ¿En qué más te apoyo?";
        }

        return response()->json([
            'status' => 'success',
            'respuesta' => $respuesta
        ]);
    }
}