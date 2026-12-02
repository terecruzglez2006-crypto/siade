@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto px-4 py-4">
    
    <!-- Encabezado Mejorado y Estilizado -->
    <div class="flex flex-col md:flex-row justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-gray-100 gap-4">
        <div>
            <div class="mb-3">
                <a href="{{ route('escuelas.frios') }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 transition">
                    <i class="fa-solid fa-arrow-left"></i> Volver al Padrón de Fríos
                </a>
            </div>
            <h2 class="text-xl font-bold text-gray-800">{{ $escuela->nom_escuela }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">Clave CCT: <span class="font-mono font-semibold text-gray-700">{{ $escuela->cct }}</span> | Total de Alumnos Registrados: <span class="font-bold text-emerald-800">{{ count($alumnos) }} / {{ $escuela->beneficiarios }}</span></p>
        </div>
        <button onclick="abrirModalCrear()" class="bg-difDark hover:bg-emerald-900 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow transition flex items-center gap-2 whitespace-nowrap">
            <i class="fa-solid fa-user-plus"></i> Agregar Alumno
        </button>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-difDark px-4 py-3 rounded-xl text-xs font-medium">
            <i class="fa-solid fa-circle-check mr-1.5"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Tabla del Padrón de Alumnos -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-gray-200 text-gray-600 text-xs uppercase font-semibold bg-gray-50">
                        <th class="py-3 px-4">#</th>
                        <th class="py-3 px-4">Nombre Completo del Alumno</th>
                        <th class="py-3 px-4 text-center">Grado</th>
                        <th class="py-3 px-4 text-center">Grupo</th>
                        <th class="py-3 px-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($alumnos as $index => $alumno)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4 text-xs text-gray-400">{{ $index + 1 }}</td>
                        <td class="py-3 px-4 font-medium">{{ trim("{$alumno->nombres} {$alumno->ape_part} {$alumno->ape_mat}") }}</td>
                        <td class="py-3 px-4 text-center font-bold">{{ $alumno->grado }}°</td>
                        <td class="py-3 px-4 text-center"><span class="bg-gray-100 px-2 py-0.5 rounded text-xs">{{ $alumno->grupo }}</span></td>
                        <td class="py-3 px-4 text-center flex justify-center items-center space-x-2">
                            <!-- Botón Editar -->
                            <button onclick='editarAlumno(@json($alumno))' class="text-difPrimary hover:text-emerald-700 p-1" title="Editar Alumno">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <!-- Botón Eliminar -->
                            <button type="button" onclick="confirmarEliminacionAlumno({{ $alumno->id_alumno }})" class="text-gray-400 hover:text-red-600 p-1" title="Eliminar Alumno">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-8 text-gray-400 text-xs">No hay alumnos registrados para esta escuela todavía. ¡Empieza agregando uno!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Registrar / Editar Alumno -->
<div id="modalAlumno" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50 backdrop-blur-sm">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full p-6 relative border border-gray-100">
        <h3 class="text-base font-bold text-gray-800 mb-4" id="modalTituloAlumno">Registrar Nuevo Alumno</h3>
        <form id="formAlumno" action="{{ route('alumnos.store', $escuela->id_escuela) }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethodAlumno" value="POST">
            
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nombre(s)</label>
                    <input type="text" name="nombres" id="inpNombres" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Apellido Paterno</label>
                    <input type="text" name="ape_part" id="inpApePart" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Apellido Materno</label>
                    <input type="text" name="ape_mat" id="inpApeMat" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Grado</label>
                        <select name="grado" id="inpGrado" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl">
                            <option value="1">1° Grado</option>
                            <option value="2">2° Grado</option>
                            <option value="3">3° Grado</option>
                            <option value="4">4° Grado</option>
                            <option value="5">5° Grado</option>
                            <option value="6">6° Grado</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Grupo</label>
                        <input type="text" name="grupo" id="inpGrupo" required placeholder="Ej. A" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl uppercase">
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="cerrarModalAlumno()" class="px-4 py-2 text-xs font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl">Cancelar</button>
                <button type="submit" class="px-4 py-2 text-xs font-semibold bg-difDark hover:bg-emerald-900 text-white rounded-xl shadow">Guardar Alumno</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function abrirModalCrear() {
        document.getElementById('modalTituloAlumno').innerText = "Registrar Nuevo Alumno";
        document.getElementById('formAlumno').action = "{{ route('alumnos.store', $escuela->id_escuela) }}";
        document.getElementById('formMethodAlumno').value = "POST";
        document.getElementById('formAlumno').reset();
        document.getElementById('modalAlumno').classList.remove('hidden');
    }

    function editarAlumno(alumno) {
        document.getElementById('modalTituloAlumno').innerText = "Editar Alumno";
        document.getElementById('formAlumno').action = `/alumnos/${alumno.id_alumno}`;
        document.getElementById('formMethodAlumno').value = "PUT";
        document.getElementById('inpNombres').value = alumno.nombres || '';
        document.getElementById('inpApePart').value = alumno.ape_part || '';
        document.getElementById('inpApeMat').value = alumno.ape_mat || '';
        document.getElementById('inpGrado').value = alumno.grado || 1;
        document.getElementById('inpGrupo').value = alumno.grupo || '';
        document.getElementById('modalAlumno').classList.remove('hidden');
    }

    function cerrarModalAlumno() {
        document.getElementById('modalAlumno').classList.add('hidden');
    }

    function confirmarEliminacionAlumno(idAlumno) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¿Deseas eliminar este alumno de la base de datos?",
            icon: null,
            showCancelButton: true,
            confirmButtonColor: '#064e3b',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            width: '380px',
            padding: '1.5rem',
            customClass: {
                popup: 'rounded-3xl shadow-2xl border border-gray-100',
                title: 'text-base font-bold text-gray-800',
                htmlContainer: 'text-xs text-gray-500 mt-1',
                confirmButton: 'rounded-xl px-4 py-2 text-xs font-semibold shadow-md',
                cancelButton: 'rounded-xl px-4 py-2 text-xs font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.createElement('form');
                form.action = '/alumnos/' + idAlumno;
                form.method = 'POST';

                let csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';

                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';

                form.appendChild(csrfToken);
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush