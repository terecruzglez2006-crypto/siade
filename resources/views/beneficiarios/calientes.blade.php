@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 space-y-6">

    <!-- Encabezado de la Sección -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <div>
            <h1 class="text-xl font-extrabold text-gray-900">Escuelas de Desayunos Calientes</h1>
            <p class="text-xs text-gray-500 mt-0.5">Listado oficial de comedores escolares y planteles registrados en el sistema.</p>
        </div>
        
        <!-- Buscador rápido -->
        <div class="w-full sm:w-72">
            <input type="text" id="buscadorEscuelas" placeholder="Buscar escuela o CCT..." class="w-full text-xs px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 bg-gray-50/50">
        </div>
    </div>

    <!-- Alertas de éxito o error -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-base"></i> {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-exclamation text-base"></i> {{ session('error') }}
    </div>
    @endif

    <!-- Tabla de Escuelas Calientes -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="tablaEscuelasCalientes">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-100 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6 text-center w-16">#</th>
                        <th class="py-3.5 px-6">CCT / Clave</th>
                        <th class="py-3.5 px-6">Turno</th>
                        <th class="py-3.5 px-6">Nombre de la Escuela</th>
                        <th class="py-3.5 px-6 text-center">Beneficiarios</th>
                        <th class="py-3.5 px-6 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs text-gray-700 font-medium">
                    @forelse($escuelasCalientes as $escuela)
                    <tr class="hover:bg-amber-50/30 transition">
                        <td class="py-4 px-6 text-center font-bold text-gray-400">
                            {{ $loop->iteration }}
                        </td>
                        <td class="py-4 px-6 font-mono font-semibold text-gray-900">
                            <span class="bg-amber-50 text-amber-800 border border-amber-200 px-2.5 py-1 rounded-lg">
                                {{ $escuela->cct }}
                            </span>
                        </td>
                        <td class="py-4 px-6 uppercase text-gray-600 font-semibold">
                            {{ $escuela->turno }}
                        </td>
                        <td class="py-4 px-6 font-bold text-gray-900 flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-xl bg-amber-100/60 text-amber-700 flex items-center justify-center shrink-0">
                                <i class="fa-solid fa-fire text-xs"></i>
                            </span>
                            {{ $escuela->nom_escuela }}
                        </td>
                        <td class="py-4 px-6 text-center">
                            <span class="bg-amber-100 text-amber-900 font-extrabold px-3 py-1 rounded-full text-[11px]">
                                {{ $escuela->beneficiarios }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <!-- Botón actualizado para ver el listado de alumnos y gestionar el CRUD -->
                            <a href="{{ route('beneficiarios.calientes.alumnos', $escuela->id) }}" class="inline-flex items-center gap-1.5 bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs px-4 py-2 rounded-xl shadow-sm transition">
                                <i class="fa-solid fa-users-gear"></i> Ver listado de alumnos
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-400 font-medium">
                            No hay escuelas de desayunos calientes registradas en el sistema.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    document.getElementById('buscadorEscuelas').addEventListener('keyup', function() {
        let filtro = this.value.toLowerCase();
        let filas = document.querySelectorAll('#tablaEscuelasCalientes tbody tr');

        filas.forEach(fila => {
            let textoFila = fila.textContent.toLowerCase();
            if(textoFila.includes(filtro)) {
                fila.style.display = '';
            } else {
                fila.style.display = 'none';
            }
        });
    });
</script>
@endsection