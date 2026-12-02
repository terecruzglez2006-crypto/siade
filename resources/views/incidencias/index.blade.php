@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto py-6">
    
    <!-- Encabezado del Módulo -->
    <div class="bg-white rounded-2xl shadow-sm p-6 sm:p-8 border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <span class="bg-red-50 text-red-800 border border-red-200 text-[11px] font-bold px-2.5 py-0.5 rounded-md">Módulo de Control Operativo</span>
            <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 mt-1">Reporte de Incidencias en Planteles</h2>
            <p class="text-xs text-gray-500 mt-0.5">Registro de aclaraciones, faltantes en ruta o reportes de comedores escolares</p>
        </div>
        <button onclick="window.print()" class="no-print bg-difDark hover:bg-emerald-900 text-white font-semibold px-4 py-2.5 rounded-xl text-xs transition shadow flex items-center gap-2">
            🖨️ Exportar Reporte a PDF
        </button>
    </div>

    <!-- Mensaje de éxito si se guardó -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- Formulario de Registro y Listado -->
    <div class="bg-white print-card rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Formulario POST -->
        <form action="{{ route('incidencias.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Nombre del Plantel / Escuela</label>
                <input type="text" name="plantel" id="inputPlantel" required placeholder="Ej. Primaria Benito Juárez (Clave 15XX...)" class="w-full px-4 py-2.5 text-xs border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Tipo de Incidencia</label>
                <select name="tipo" id="selectTipo" class="w-full px-4 py-2.5 text-xs border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary bg-white">
                    <option value="Faltante parcial en dotación de insumos">Faltante parcial en dotación de insumos</option>
                    <option value="Atraso en la ruta de distribución">Atraso en la ruta de distribución</option>
                    <option value="Suspensión temporal de actividades escolares">Suspensión temporal de actividades escolares</option>
                    <option value="Solicitud de mantenimiento en comedor">Solicitud de mantenimiento en comedor</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Descripción detallada</label>
                <textarea name="descripcion" id="inputDesc" rows="3" required placeholder="Describe la situación..." class="w-full px-4 py-2.5 text-xs border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary"></textarea>
            </div>
            <button type="submit" class="no-print w-full bg-difDark hover:bg-emerald-900 text-white font-semibold py-3 rounded-xl text-xs transition shadow">
                Registrar e Imprimir Reporte Oficial
            </button>
        </form>

        <!-- Listado Dinámico de Incidencias desde la BD -->
        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-gray-800 mb-4">Últimas Incidencias Atendidas</h3>
                <div class="space-y-3 max-h-80 overflow-y-auto pr-1">
                    @forelse($incidencias as $inc)
                    <div class="bg-white p-3.5 rounded-xl border border-gray-200 shadow-sm text-xs">
                        <div class="flex justify-between items-center mb-1">
                            <span class="font-bold text-gray-800">{{ $inc->plantel }}</span>
                            <span class="{{ $inc->estatus == 'Resuelto' ? 'bg-emerald-100 text-difDark' : 'bg-amber-100 text-amber-800' }} px-2 py-0.5 rounded text-[10px] font-bold">
                                {{ $inc->estatus }}
                            </span>
                        </div>
                        <p class="text-gray-600 font-medium text-[11px] mb-1">[{{ $inc->tipo }}]</p>
                        <p class="text-gray-500 text-[11px]">{{ $inc->descripcion }}</p>
                    </div>
                    @empty
                    <p class="text-xs text-gray-400 text-center py-6">No hay incidencias registradas por el momento.</p>
                    @endforelse
                </div>
            </div>
            <p class="text-[11px] text-gray-400 text-center mt-4">Sistema de monitoreo operativo DIF 2026</p>
        </div>

    </div>
</div>
@endsection