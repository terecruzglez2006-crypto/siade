@extends('layouts.app')

@section('content')
<!-- Estilos de Leaflet (API Mapa Interactivo) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<div class="space-y-6">
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-difDark px-4 py-3 rounded-xl text-xs font-medium">
            <i class="fa-solid fa-circle-check mr-1.5"></i> {{ session('success') }}
        </div>
    @endif

    <!-- 1. Catálogo de Escuelas -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div>
                <h2 class="text-lg font-bold text-gray-800">Catálogo de Escuelas y Rutas de Distribución</h2>
                <p class="text-xs text-gray-500">Gestión conectada a base de datos del padrón de desayunos.</p>
            </div>
            <div class="flex items-center gap-3 w-full md:w-auto">
                <div class="relative flex-1 md:w-72">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" id="searchInput" onkeyup="filtrarEscuelas()" placeholder="Buscar escuela o clave..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
                </div>
                <button onclick="abrirModal()" class="bg-difDark hover:bg-emerald-900 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow transition flex items-center gap-2 whitespace-nowrap">
                    <i class="fa-solid fa-plus"></i> Nueva Escuela
                </button>
            </div>
        </div>

        <div class="overflow-x-auto max-h-96 overflow-y-auto">
            <table id="tablaEscuelas" class="w-full text-left border-collapse text-sm">
                <thead class="sticky top-0 bg-gray-50 z-10">
                    <tr class="border-b border-gray-200 text-gray-600 text-xs uppercase font-semibold">
                        <th class="py-3 px-4">CCT / CLAVE</th>
                        <th class="py-3 px-4">NOMBRE DE LA ESCUELA</th>
                        <th class="py-3 px-4">NIVEL</th>
                        <th class="py-3 px-4">RUTA ASIGNADA</th>
                        <th class="py-3 px-4 text-center">BENEFICIARIOS</th>
                        <th class="py-3 px-4">MODALIDAD</th>
                        <th class="py-3 px-4 text-center">ACCIONES</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse($escuelas as $esc)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="py-3 px-4 font-mono text-xs">{{ $esc->cct }}</td>
                        <td class="py-3 px-4 font-medium">{{ $esc->nom_escuela }}</td>
                        <td class="py-3 px-4">{{ $esc->niv_edu }}</td>
                        <td class="py-3 px-4"><span class="bg-gray-100 text-gray-800 px-2 py-0.5 rounded text-xs">{{ $esc->ruta }}</span></td>
                        <td class="py-3 px-4 text-center font-bold">{{ $esc->beneficiarios }}</td>
                        <td class="py-3 px-4">
                            <span class="{{ $esc->modalidad == 'Calientes' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }} text-xs px-2 py-0.5 rounded-full font-medium">
                                {{ $esc->modalidad }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-center flex justify-center items-center space-x-2">
                            <button onclick='editarEscuela(@json($esc))' class="text-difPrimary p-1 hover:text-emerald-700" title="Editar">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                            
                            <!-- Botón de eliminar conectado al Modal Institucional -->
                            <button type="button" onclick="confirmarEliminacion({{ $esc->id_escuela }})" class="text-gray-400 hover:text-red-600 p-1" title="Eliminar">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-6 text-gray-400 text-xs">No hay escuelas registradas todavía.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Mapa Interactivo Real (API Leaflet + OpenStreetMap) -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-2">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Mapa Georreferenciado de Cobertura y Rutas</h3>
                <p class="text-xs text-gray-500">Pines cargados en tiempo real desde MySQL. Haz clic en el mapa para copiar coordenadas de un nuevo plantel.</p>
            </div>
            <span class="text-xs bg-emerald-50 text-difDark px-3 py-1 rounded-full font-medium border border-emerald-200">
                <i class="fa-solid fa-satellite-dish text-emerald-600 mr-1"></i> API OpenStreetMap Activa
            </span>
        </div>

        <div id="mapaReal" class="w-full h-96 rounded-xl border border-gray-200 z-10"></div>
    </div>
</div>

<!-- Modal Registrar / Editar Escuela en Base de Datos -->
<div id="modalEscuela" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 relative">
        <h3 class="text-lg font-bold text-gray-800 mb-4" id="modalTitulo">Registrar Nueva Escuela</h3>
        <form id="formEscuela" action="{{ route('escuelas.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">CCT / Clave</label>
                    <input type="text" name="cct" id="inpCct" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nivel Educativo</label>
                    <select name="niv_edu" id="inpNivel" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl">
                        <option value="Preescolar">Preescolar</option>
                        <option value="Primaria">Primaria</option>
                        <option value="Telesecundaria">Telesecundaria</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-gray-500 mb-1">Nombre de la Escuela</label>
                    <input type="text" name="nom_escuela" id="inpNombre" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Ruta Asignada</label>
                    <select name="ruta" id="inpRuta" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl">
                        <option value="Ruta Norte">Ruta Norte</option>
                        <option value="Ruta Centro">Ruta Centro</option>
                        <option value="Ruta Sur">Ruta Sur</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Modalidad</label>
                    <select name="modalidad" id="inpModalidad" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl">
                        <option value="Fríos">Fríos</option>
                        <option value="Calientes">Calientes</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Beneficiarios</label>
                    <input type="number" name="beneficiarios" id="inpBeneficiarios" required value="0" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Turno</label>
                    <input type="text" name="turno" id="inpTurno" value="MATUTINO" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Latitud GPS</label>
                    <input type="text" name="latitud" id="inpLat" value="19.3694" required class="w-full px-3 py-2 text-xs font-mono border border-gray-200 rounded-xl bg-gray-50">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-1">Longitud GPS</label>
                    <input type="text" name="longitud" id="inpLon" value="-99.7575" required class="w-full px-3 py-2 text-xs font-mono border border-gray-200 rounded-xl bg-gray-50">
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="cerrarModal()" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl">Cancelar</button>
                <button type="submit" class="px-4 py-2 text-sm bg-difDark hover:bg-emerald-900 text-white rounded-xl shadow">Guardar en BD</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // Inicializar mapa centrado en Almoloya de Juárez
    const map = L.map('mapaReal').setView([19.3694, -99.7575], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Cargar marcadores dinámicos desde la BD
    const escuelasData = @json($escuelas);
    escuelasData.forEach(esc => {
        if (esc.latitud && esc.longitud) {
            const marker = L.marker([esc.latitud, esc.longitud]).addTo(map);
            marker.bindPopup(`
                <div class="text-xs font-sans">
                    <span class="font-bold text-emerald-800">${esc.nom_escuela}</span><br>
                    <strong>CCT:</strong> ${esc.cct}<br>
                    <strong>Ruta:</strong> ${esc.ruta} (${esc.modalidad})<br>
                    <strong>Beneficiarios:</strong> ${esc.beneficiarios} alumnos
                </div>
            `);
        }
    });

    // Permitir hacer clic en el mapa para registrar nueva escuela con esas coordenadas
    map.on('click', function(e) {
        abrirModal();
        document.getElementById('inpLat').value = e.latlng.lat.toFixed(6);
        document.getElementById('inpLon').value = e.latlng.lng.toFixed(6);
    });

    function abrirModal() {
        document.getElementById('modalTitulo').innerText = "Registrar Nueva Escuela";
        document.getElementById('formEscuela').action = "{{ route('escuelas.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('formEscuela').reset();
        document.getElementById('modalEscuela').classList.remove('hidden');
    }

    function editarEscuela(esc) {
        document.getElementById('modalTitulo').innerText = "Editar Escuela";
        document.getElementById('formEscuela').action = `/escuelas/${esc.id_escuela}`;
        document.getElementById('formMethod').value = "PUT";
        document.getElementById('inpCct').value = esc.cct;
        document.getElementById('inpNombre').value = esc.nom_escuela;
        document.getElementById('inpNivel').value = esc.niv_edu;
        document.getElementById('inpRuta').value = esc.ruta;
        document.getElementById('inpModalidad').value = esc.modalidad;
        document.getElementById('inpBeneficiarios').value = esc.beneficiarios;
        document.getElementById('inpTurno').value = esc.turno;
        document.getElementById('inpLat').value = esc.latitud;
        document.getElementById('inpLon').value = esc.longitud;
        document.getElementById('modalEscuela').classList.remove('hidden');
    }

    function cerrarModal() {
        document.getElementById('modalEscuela').classList.add('hidden');
    }

    function filtrarEscuelas() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('#tablaEscuelas tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
        });
    }

    // Modal de Eliminación Estilizado, Compacto y con Verde Institucional
    function confirmarEliminacion(idEscuela) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¿Deseas eliminar esta escuela de la base de datos?",
            icon: null, // Sin icono feo flotando
            showCancelButton: true,
            confirmButtonColor: '#064e3b', // Verde institucional obscuro (difDark)
            cancelButtonColor: '#6b7280',  // Gris neutro moderno
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            width: '380px',                // Tamaño compacto y estético
            padding: '1.5rem',
            customClass: {
                popup: 'rounded-3xl shadow-2xl border border-gray-100', // Bordes bien redondeados estilo Tailwind
                title: 'text-base font-bold text-gray-800',
                htmlContainer: 'text-xs text-gray-500 mt-1',
                confirmButton: 'rounded-xl px-4 py-2 text-xs font-semibold shadow-md',
                cancelButton: 'rounded-xl px-4 py-2 text-xs font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.createElement('form');
                form.action = '/escuelas/' + idEscuela;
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