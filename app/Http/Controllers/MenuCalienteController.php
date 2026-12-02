<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuCalienteController extends Controller
{
    public function index()
    {
        // Opcional: Puedes consultar una tabla de la BD o definir los menús institucionales del DIF
        $menus = [
            [
                'ciclo' => 'Menú Ciclo A',
                'badge_color' => 'bg-white/90 text-difDark',
                'titulo' => 'Guisado de Lentejas con Verduras y Arroz',
                'descripcion' => 'Aporte equilibrado de hierro, fibra y carbohidratos complejos para el desarrollo escolar.',
                'complementos' => [
                    'Tortillas de maíz calientes',
                    'Agua de fruta natural de la estación',
                    'Porción de pollo deshebrado'
                ],
                'energia' => '380 kcal',
                'kcal_color' => 'text-difDark bg-emerald-50 border-emerald-100',
                'imagen' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'ciclo' => 'Menú Ciclo B',
                'badge_color' => 'bg-white/90 text-amber-800',
                'titulo' => 'Sopa de Pasta con Frijoles de la Olla',
                'descripcion' => 'Excelente fuente de proteína vegetal y energía sostenida para las actividades de la jornada.',
                'complementos' => [
                    'Verdura picada (zanahoria y chícharo)',
                    'Fruta de temporada regional',
                    'Bistec de res en tiritas'
                ],
                'energia' => '410 kcal',
                'kcal_color' => 'text-amber-800 bg-amber-50 border-amber-100',
                'imagen' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=600&q=80'
            ],
            [
                'ciclo' => 'Menú Ciclo C',
                'badge_color' => 'bg-white/90 text-blue-800',
                'titulo' => 'Desayuno Tradicional con Huevo y Frijoles',
                'descripcion' => 'Alto contenido biológico proteico ideal para el rendimiento cognitivo matutino de los alumnos.',
                'complementos' => [
                    'Guisado de huevo a la mexicana',
                    'Frijoles refritos con aceite vegetal',
                    'Agua de sabor y pan integral'
                ],
                'energia' => '440 kcal',
                'kcal_color' => 'text-blue-800 bg-blue-50 border-blue-100',
                'imagen' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=600&q=80'
            ]
        ];

        return view('menus.calientes', compact('menus'));
    }
}