@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto py-6">
    
    <!-- Tarjeta Encabezado Didáctica -->
    <div class="bg-white rounded-2xl shadow-sm p-6 sm:p-8 border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
        <div class="flex items-start space-x-4">
            <a href="{{ route('beneficiarios.calientes') }}" class="px-3 py-2 bg-gray-50 hover:bg-amber-50 rounded-xl text-amber-800 border border-gray-200 transition mt-1 text-xs font-semibold" title="Volver">
                ← Volver
            </a>
            <div>
                <span class="bg-amber-100 text-amber-900 text-[11px] font-bold px-2.5 py-0.5 rounded-md">Guía Didáctica Escolar 2026</span>
                <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 tracking-tight mt-1">Recetario y Menús del Comedor Caliente</h2>
                <p class="text-xs text-gray-500 mt-0.5">Preparaciones equilibradas con base en los insumos del DIF y aportación comunitaria</p>
            </div>
        </div>

        <div class="bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-200/80 rounded-2xl p-4 text-center shadow-sm w-full md:w-auto">
            <p class="text-[10px] uppercase tracking-wider text-amber-800 font-bold">Cuota de Recuperación Sugerida</p>
            <p class="text-lg font-extrabold text-amber-900 mt-0.5">$3.00 - $5.00 <span class="text-xs font-normal text-amber-700">MXN / porción</span></p>
        </div>
    </div>

    <!-- Grid de Menús Dinámico -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($menus as $menu)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col justify-between hover:shadow-md transition">
            <div>
                <!-- Imagen de Referencia Real del Platillo -->
                <div class="h-48 w-full overflow-hidden relative bg-gray-100">
                    <img src="{{ $menu['imagen'] }}" alt="{{ $menu['titulo'] }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 {{ $menu['badge_color'] }} backdrop-blur-sm text-xs font-bold px-3 py-1 rounded-full shadow">
                        {{ $menu['ciclo'] }}
                    </span>
                </div>
                
                <div class="p-6">
                    <h3 class="text-base font-bold text-gray-800 mb-2 leading-snug">{{ $menu['titulo'] }}</h3>
                    <p class="text-xs text-gray-500 mb-4 leading-relaxed">{{ $menu['descripcion'] }}</p>
                    
                    <div class="space-y-2 text-xs text-gray-600 border-t border-gray-100 pt-4">
                        <p class="font-semibold text-gray-700 mb-2">Complemento fresco (Cuota escolar):</p>
                        @foreach($menu['complementos'] as $comp)
                        <p>• {{ $comp }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="p-6 pt-0 flex items-center justify-between text-xs border-t border-gray-100 mt-2">
                <span class="text-gray-400 font-medium">Aporte energético:</span>
                <span class="font-extrabold {{ $menu['kcal_color'] }} px-3 py-1 rounded-lg border">{{ $menu['energia'] }}</span>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Sección Didáctica sobre Cuotas y Operación -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 space-y-3">
        <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
            <span>💡</span> Lineamientos de Operación y Cuota de Recuperación
        </h3>
        <p class="text-xs text-gray-600 leading-relaxed">
            Los comedores escolares operan mediante la coordinación conjunta entre el DIF Municipal de Almoloya de Juárez y los comités de padres de familia. Los insumos secos son surtidos periódicamente por el sistema municipal, mientras que la cuota de recuperación voluntaria ($3.00 - $5.00 MXN) aportada por los padres se destina exclusivamente a la adquisición de carne fresca, verduras del día y gas para la cocción higiénica de los alimentos.
        </p>
    </div>

</div>
@endsection