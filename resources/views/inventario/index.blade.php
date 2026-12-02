@extends('layouts.app')

@section('content')
<div class="space-y-8 max-w-5xl mx-auto py-6">
    
    <!-- Encabezado de Sección -->
    <div class="text-center max-w-2xl mx-auto space-y-2">
        <span class="bg-emerald-50 text-difDark text-[11px] font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider border border-emerald-100 shadow-sm">
            <i class="fa-solid fa-boxes-stacked mr-1"></i> Control Logístico
        </span>
        <h2 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">
            Control de Inventarios por Modalidad
        </h2>
        <p class="text-xs text-gray-500 leading-relaxed">
            Seleccione la categoría operativa para gestionar lotes, fechas de caducidad y stock actual en el almacén central de Almoloya de Juárez.
        </p>
    </div>

    <!-- Tarjetas de Selección Estilizadas e Institucionales -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Card 1: Inventario Desayunos Fríos -->
        <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-gray-100 p-8 flex flex-col justify-between transition-all duration-300 group transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-bl-full -z-0 opacity-50 group-hover:scale-110 transition"></div>
            
            <div class="relative z-10 space-y-5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-difDark flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-snowflake"></i>
                    </div>
                    <span class="bg-emerald-50 text-difDark text-[11px] font-bold px-3 py-1 rounded-full border border-emerald-200">
                        Stock Activo
                    </span>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-difDark transition">Inventario Desayunos Fríos</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mt-2">
                        Gestione el stock de leche semidescremada, mix de frutas y barras de cereal con registro preciso de lote y caducidad.
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 text-xs text-gray-600 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 font-medium">Lotes registrados en BD:</span>
                        <span class="font-bold text-gray-800 bg-white px-2.5 py-1 rounded-lg border border-gray-200 shadow-sm">{{ $totalLotes }} Lotes</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 font-medium">Estado de insumos:</span>
                        <span class="font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Óptimo para distribución</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6">
                <!-- Enlace al submódulo de Inventario Frío -->
                <!-- Enlace corregido para que el botón de Gestionar Insumos Fríos abra el catálogo correcto -->
                <a href="{{ route('inventario.frios') }}" class="w-full bg-difDark hover:bg-emerald-900 text-white text-xs font-bold py-3.5 px-4 rounded-2xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group">
                    <span>Gestionar Insumos Fríos</span>
                    <i class="fa-solid fa-arrow-right text-xs transition transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

        <!-- Card 2: Inventario Desayunos Calientes -->
        <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-gray-100 p-8 flex flex-col justify-between transition-all duration-300 group transform hover:-translate-y-1 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-amber-50 rounded-bl-full -z-0 opacity-50 group-hover:scale-110 transition"></div>
            
            <div class="relative z-10 space-y-5">
                <div class="flex items-center justify-between">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <span class="bg-amber-50 text-amber-700 text-[11px] font-bold px-3 py-1 rounded-full border border-amber-200">
                        Almacén Central
                    </span>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-difDark transition">Inventario Desayunos Calientes</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mt-2">
                        Gestione la despensa completa: leguminosas, atún, cereales, pastas, aceites y semillas con sus respectivos lotes de control.
                    </p>
                </div>

                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-100 text-xs text-gray-600 space-y-2">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 font-medium">Canastas base operativas:</span>
                        <span class="font-bold text-gray-800 bg-white px-2.5 py-1 rounded-lg border border-gray-200 shadow-sm">{{ $totalUnidades }} Unidades</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-400 font-medium">Estado de insumos:</span>
                        <span class="font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">Surtido completo</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6">
                <!-- Enlace al submódulo de Inventario Caliente -->
                <a href="{{ route('inventarios.calientes') }}" class="w-full bg-difDark hover:bg-emerald-900 text-white text-xs font-bold py-3.5 px-4 rounded-2xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group">
                    <span>Gestionar Insumos Calientes</span>
                    <i class="fa-solid fa-arrow-right text-xs transition transform group-hover:translate-x-1"></i>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection