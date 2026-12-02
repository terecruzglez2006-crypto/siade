@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 space-y-6">

    <!-- Encabezado con Datos de la Escuela -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('beneficiarios.calientes') }}" class="text-xs font-bold text-amber-600 hover:underline flex items-center gap-1">
                    <i class="fa-solid fa-arrow-left"></i> Volver a escuelas
                </a>
                <span class="text-gray-300">/</span>
                <span class="bg-amber-50 text-amber-800 font-mono text-[10px] font-bold px-2 py-0.5 rounded border border-amber-200">{{ $escuela->cct }}</span>
            </div>
            <h1 class="text-xl font-extrabold text-gray-900">{{ $escuela->nom_escuela }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">Padrón oficial de alumnos beneficiarios ({{ $alumnos->count() }} inscritos en Desayunos Calientes).</p>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            <!-- Buscador rápido de alumnos -->
            <input type="text" id="buscadorAlumnos" placeholder="Buscar alumno o folio..." class="text-xs px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 bg-gray-50/50 w-full sm:w-60">
            
            <!-- Botón Agregar Alumno -->
            <button onclick="abrirModalNuevo()" class="inline-flex items-center gap-1.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-sm transition whitespace-nowrap">
                <i class="fa-solid fa-user-plus"></i> Nuevo Alumno
            </button>
        </div>
    </div>

    <!-- Alertas -->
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

    <!-- Tabla de Alumnos -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="tablaAlumnos">
                <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-100 text-[11px] font-bold text-gray-500 uppercase tracking-wider">
                        <th class="py-3.5 px-6 text-center w-16">#</th>
                        <th class="py-3.5 px-6">Folio</th>
                        <th class="py-3.5 px-6">Apellido Paterno</th>
                        <th class="py-3.5 px-6">Apellido Materno</th>
                        <th class="py-3.5 px-6">Nombre(s)</th>
                        <th class="py-3.5 px-6 text-center">Grado</th>
                        <th class="py-3.5 px-6 text-center">Grupo</th>
                        <th class="py-3.5 px-6 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs text-gray-700 font-medium">
                    @forelse($alumnos as $alumno)
                    <tr class="hover:bg-amber-50/30 transition">
                        <td class="py-4 px-6 text-center font-bold text-gray-400">{{ $loop->iteration }}</td>
                        <td class="py-4 px-6 font-mono font-semibold text-gray-600">{{ $alumno->folio ?? '—' }}</td>
                        <td class="py-4 px-6 font-bold text-gray-900 uppercase">{{ $alumno->apo_part }}</td>
                        <td class="py-4 px-6 font-bold text-gray-900 uppercase">{{ $alumno->ape_mat }}</td>
                        <td class="py-4 px-6 font-bold text-gray-900 uppercase">{{ $alumno->nombres }}</td>
                        <td class="py-4 px-6 text-center font-semibold text-gray-600 uppercase">{{ $alumno->grado }}</td>
                        <td class="py-4 px-6 text-center font-semibold text-gray-600 uppercase">{{ $alumno->grupo }}</td>
                        <td class="py-4 px-6 text-center flex items-center justify-center gap-2">
                            <!-- Botón Editar Alumno -->
                            <button type="button" 
                                onclick="abrirModalEditar({{ $alumno->id_alumno }}, '{{ $alumno->folio }}', '{{ $alumno->nombres }}', '{{ $alumno->apo_part }}', '{{ $alumno->ape_mat }}', '{{ $alumno->grado }}', '{{ $alumno->grupo }}')"
                                class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-600 hover:text-white flex items-center justify-center transition" title="Editar alumno">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </button>

                            <!-- Botón Eliminar Alumno -->
                            <form action="{{ route('beneficiarios.calientes.alumnos.destroy', $alumno->id_alumno) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar a este alumno del padrón?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-600 hover:text-white flex items-center justify-center transition" title="Eliminar alumno">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-gray-400 font-medium">
                            No hay alumnos registrados en el padrón de esta escuela.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL PARA REGISTRAR / EDITAR ALUMNO -->
<div id="modalAlumno" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 space-y-4 shadow-xl border border-gray-100">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 id="tituloModal" class="font-extrabold text-gray-900 text-sm">Registrar Nuevo Alumno</h3>
            <button onclick="cerrarModalAlumno()" class="text-gray-400 hover:text-gray-600">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form action="{{ route('beneficiarios.calientes.alumnos.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="escuela_id" value="{{ $escuela->id }}">
            <input type="hidden" name="id_alumno" id="inputIdAlumno">

            <div>
                <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Folio:</label>
                <input type="text" name="folio" id="inputFolio" placeholder="Ej. 430101" class="w-full text-xs px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 font-mono">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Nombre(s):</label>
                <input type="text" name="nombres" id="inputNombres" required class="w-full text-xs px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 uppercase">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Apellido Paterno:</label>
                    <input type="text" name="apo_part" id="inputApoPart" required class="w-full text-xs px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 uppercase">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Apellido Materno:</label>
                    <input type="text" name="ape_mat" id="inputApeMat" class="w-full text-xs px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 uppercase">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Grado:</label>
                    <select name="grado" id="inputGrado" required class="w-full text-xs px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 uppercase bg-white">
                        <option value="PRIMERO">PRIMERO</option>
                        <option value="SEGUNDO">SEGUNDO</option>
                        <option value="TERCERO">TERCERO</option>
                        <option value="CUARTO">CUARTO</option>
                        <option value="QUINTO">QUINTO</option>
                        <option value="SEXTO">SEXTO</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Grupo:</label>
                    <input type="text" name="grupo" id="inputGrupo" required placeholder="A" class="w-full text-xs px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 text-center uppercase">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" onclick="cerrarModalAlumno()" class="px-4 py-2 rounded-xl text-xs font-bold text-gray-500 hover:bg-gray-100 transition">Cancelar</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-600 hover:bg-amber-700 text-white shadow-sm transition">Guardar Alumno</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirModalNuevo() {
        document.getElementById('tituloModal').textContent = 'Registrar Nuevo Alumno';
        document.getElementById('inputIdAlumno').value = '';
        document.getElementById('inputFolio').value = '';
        document.getElementById('inputNombres').value = '';
        document.getElementById('inputApoPart').value = '';
        document.getElementById('inputApeMat').value = '';
        document.getElementById('inputGrado').value = 'PRIMERO';
        document.getElementById('inputGrupo').value = 'A';
        document.getElementById('modalAlumno').classList.remove('hidden');
    }

    function abrirModalEditar(id, folio, nombres, apoPart, apeMat, grado, grupo) {
        document.getElementById('tituloModal').textContent = 'Editar Datos del Alumno';
        document.getElementById('inputIdAlumno').value = id;
        document.getElementById('inputFolio').value = folio;
        document.getElementById('inputNombres').value = nombres;
        document.getElementById('inputApoPart').value = apoPart;
        document.getElementById('inputApeMat').value = apeMat;
        document.getElementById('inputGrado').value = grado.toUpperCase();
        document.getElementById('inputGrupo').value = grupo;
        document.getElementById('modalAlumno').classList.remove('hidden');
    }

    function cerrarModalAlumno() {
        document.getElementById('modalAlumno').classList.add('hidden');
    }

    // Buscador en tiempo real de alumnos
    document.getElementById('buscadorAlumnos').addEventListener('keyup', function() {
        let filtro = this.value.toLowerCase();
        let filas = document.querySelectorAll('#tablaAlumnos tbody tr');

        filas.forEach(fila => {
            let textoFila = fila.textContent.toLowerCase();
            fila.style.display = textoFila.includes(filtro) ? '' : 'none';
        });
    });
</script>
@endsection