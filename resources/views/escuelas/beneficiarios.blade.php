@extends('layouts.app')

@section('content')
<div class="py-6 max-w-6xl mx-auto space-y-10">
    
    <!-- Encabezado de Sección Rediseñado -->
    <div class="text-center space-y-3">
        <div class="inline-flex items-center gap-2 bg-emerald-50 text-difDark border border-emerald-200 text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider shadow-sm">
            <i class="fa-solid fa-clipboard-user text-emerald-600"></i> Módulo Asistencial y Padrón
        </div>
        <h2 class="text-3xl sm:text-4xl font-black text-gray-900 tracking-tight">
            Seleccione el Programa de Desayunos
        </h2>
        <p class="text-sm text-gray-500 max-w-lg mx-auto leading-relaxed">
            Elija la modalidad operativa para consultar el padrón escolar georreferenciado, realizar el pase de lista y registrar asistencias.
        </p>
    </div>

    <!-- Tarjetas de Selección Dinámicas -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full">
        
        <!-- Tarjeta Desayunos Fríos -->
        <div class="bg-white rounded-3xl shadow-md hover:shadow-2xl border border-gray-100 p-8 transition-all duration-300 flex flex-col justify-between group relative overflow-hidden transform hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-36 h-36 bg-gradient-to-br from-blue-50 to-emerald-50 rounded-bl-full -z-0 opacity-70 group-hover:scale-125 transition duration-500"></div>
            
            <div class="relative z-10 space-y-6">
                <div class="flex justify-between items-center">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-snowflake"></i>
                    </div>
                    <span class="text-xs font-bold bg-blue-50 text-blue-700 px-3 py-1 rounded-full border border-blue-200 shadow-sm">
                        Modalidad Individual
                    </span>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-difDark transition">Desayunos Fríos</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mt-2">
                        Dotación diaria de leche UHT, galletas integrales, barras y frutos secos para planteles incorporados al sistema municipal.
                    </p>
                </div>

                <!-- Estadísticas desde Base de Datos -->
                <div class="grid grid-cols-2 gap-3 bg-gray-50/80 p-4 rounded-2xl border border-gray-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-gray-400 block">Planteles Activos</span>
                        <span class="text-lg font-black text-gray-800">{{ $totalFrios }} Escuelas</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-gray-400 block">Niveles de Atención</span>
                        <span class="text-xs font-bold text-difDark">Preescolar y Primaria</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6">
                <a href="{{ route('escuelas.frios') }}" class="w-full bg-difDark hover:bg-emerald-900 text-white text-sm font-bold py-3.5 px-4 rounded-2xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group">
                    <span>Ver Padrón de Fríos</span>
                    <i class="fa-solid fa-arrow-right text-xs transition transform group-hover:translate-x-1.5"></i>
                </a>
            </div>
        </div>

        <!-- Tarjeta Desayunos Calientes -->
        <div class="bg-white rounded-3xl shadow-md hover:shadow-2xl border border-gray-100 p-8 transition-all duration-300 flex flex-col justify-between group relative overflow-hidden transform hover:-translate-y-1">
            <div class="absolute top-0 right-0 w-36 h-36 bg-gradient-to-br from-amber-50 to-orange-50 rounded-bl-full -z-0 opacity-70 group-hover:scale-125 transition duration-500"></div>
            
            <div class="relative z-10 space-y-6">
                <div class="flex justify-between items-center">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-fire-burner"></i>
                    </div>
                    <span class="text-xs font-bold bg-amber-50 text-amber-700 px-3 py-1 rounded-full border border-amber-200 shadow-sm">
                        Modalidad Comedor
                    </span>
                </div>

                <div>
                    <h3 class="text-xl font-bold text-gray-800 group-hover:text-difDark transition">Desayunos Calientes</h3>
                    <p class="text-xs text-gray-500 leading-relaxed mt-2">
                        Dotación de insumos alimentarios variados para la preparación y distribución de platillos calientes en comedores escolares.
                    </p>
                </div>

                <!-- Estadísticas desde Base de Datos -->
                <div class="grid grid-cols-2 gap-3 bg-gray-50/80 p-4 rounded-2xl border border-gray-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-gray-400 block">Planteles Activos</span>
                        <span class="text-lg font-black text-gray-800">{{ $totalCalientes }} Escuelas</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-gray-400 block">Niveles de Atención</span>
                        <span class="text-xs font-bold text-difDark">Preescolar y Primaria</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6">
                <a href="{{ route('beneficiarios.calientes') }}" class="w-full bg-difDark hover:bg-emerald-900 text-white text-center py-3 rounded-xl font-semibold transition flex items-center justify-center gap-2 shadow">
                    <span>Ver Padrón de Calientes</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

    </div>

</div>
@endsection