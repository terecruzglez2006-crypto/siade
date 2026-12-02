@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6 sm:p-8 border border-gray-100">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4 border-b border-gray-100 pb-6">
        <div class="flex items-center space-x-3 w-full md:w-auto">
            <a href="{{ url('/') }}" class="p-2.5 bg-gray-50 hover:bg-emerald-50 rounded-xl text-difDark border border-gray-200 transition">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Escuelas de Desayunos Fríos</h2>
                <p class="text-xs text-gray-500">Listado oficial de planteles incorporados para entrega de paquetes fríos</p>
            </div>
        </div>

        <div class="relative w-full md:w-72">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-solid fa-magnifying-glass"></i></span>
            <input type="text" id="searchInput" onkeyup="filtrar()" placeholder="Buscar escuela o CCT..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-100">
        <table id="tablaFrios" class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-gray-200 text-gray-600 text-xs uppercase bg-gray-50/70 font-bold tracking-wider">
                    <th class="py-4 px-4">#</th>
                    <th class="py-4 px-4">CCT / CLAVE</th>
                    <th class="py-4 px-4">TURNO</th>
                    <th class="py-4 px-4">NOMBRE DE LA ESCUELA</th>
                    <th class="py-4 px-4 text-center">BENEFICIARIOS</th>
                    <th class="py-4 px-4 text-center">ACCIONES</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700">
                @foreach($escuelas as $index => $escuela)
                <tr class="hover:bg-emerald-50/40 transition">
                    <td class="py-4 px-4 text-xs font-semibold text-gray-400">{{ $index + 1 }}</td>
                    <td class="py-4 px-4 font-mono text-xs font-bold text-difDark">
                        <span class="bg-amber-50 text-amber-800 border border-amber-200 px-2.5 py-1 rounded-lg">{{ $escuela->cct }}</span>
                    </td>
                    <td class="py-4 px-4 text-xs font-medium text-gray-500">{{ $escuela->turno }}</td>
                    <td class="py-4 px-4 font-semibold text-gray-800">
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-lg bg-emerald-100 text-difDark flex items-center justify-center text-xs"><i class="fa-solid fa-school"></i></div>
                            {{ $escuela->nom_escuela }}
                        </div>
                    </td>
                    <td class="py-4 px-4 text-center font-extrabold text-difDark">
                        <span class="bg-emerald-50 text-difDark px-3 py-1 rounded-full text-xs border border-emerald-100">{{ $escuela->beneficiarios }}</span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <!-- Enlace corregido para mandar al listado de alumnos individual por escuela -->
                        <a href="{{ route('alumnos.index', $escuela->id_escuela) }}" class="bg-difDark hover:bg-emerald-900 text-white text-xs px-3.5 py-2 rounded-xl font-semibold shadow-sm transition inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-users"></i> Ver Listado de Alumnos
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filtrar() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('#tablaFrios tbody tr').forEach(r => {
            r.style.display = r.innerText.toLowerCase().includes(input) ? "" : "none";
        });
    }
</script>
@endpush