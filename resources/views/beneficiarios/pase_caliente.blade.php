@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 space-y-4">

    <!-- Barra de acciones superior y selector rápido de escuelas -->
    <div class="no-print bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex flex-wrap justify-between items-center gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('beneficiarios.calientes') }}" class="p-2.5 bg-gray-50 hover:bg-amber-50 rounded-xl text-difDark border border-gray-200 transition" title="Volver al listado general">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-sm font-bold text-gray-800">Formato Oficial: Desayuno Escolar Caliente</h2>
                <p class="text-[11px] text-gray-500">Gestión de beneficiarios mediante modales, control de asistencia y firmas.</p>
            </div>
        </div>

        <!-- Selector rápido de escuelas para cambiar al instante -->
        <div class="flex items-center gap-2 w-full md:w-auto">
            <span class="text-xs font-bold text-gray-600 uppercase whitespace-nowrap hidden sm:inline">Escuela:</span>
            <select onchange="cambiarEscuela(this.value)" class="text-xs px-3 py-2 rounded-xl border border-gray-200 focus:outline-none focus:border-amber-600 bg-gray-50 font-bold text-gray-900 w-full md:w-72">
                @php
                    $listaEscuelas = DB::table('escuelas_calientes')->orderBy('nom_escuela', 'asc')->get();
                @endphp
                @foreach($listaEscuelas as $esc)
                    <option value="{{ route('beneficiarios.calientes.pase', $esc->id) }}" {{ $esc->id == $escuela->id ? 'selected' : '' }}>
                        {{ $esc->cct }} — {{ $esc->nom_escuela }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" onclick="abrirModalCrear()" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold px-4 py-2 rounded-xl shadow transition flex items-center gap-1.5">
                <i class="fa-solid fa-user-plus"></i> Agregar Alumno
            </button>
            <button type="button" onclick="marcarTodos()" class="bg-emerald-50 hover:bg-emerald-100 text-difDark border border-emerald-200 text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                <i class="fa-solid fa-check-double mr-1"></i> Marcar Todo
            </button>
            <!-- Botón modificado para validar firmas -->
            <button type="button" onclick="validarFirmasYImprimir()" class="bg-difDark hover:bg-emerald-900 text-white text-xs font-semibold px-4 py-2 rounded-xl shadow transition flex items-center gap-1.5">
                <i class="fa-solid fa-print"></i> Imprimir / PDF
            </button>
        </div>
    </div>

    <!-- Alerta de éxito -->
    @if(session('success'))
    <div class="no-print bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2">
        <i class="fa-solid fa-circle-check text-base"></i> {{ session('success') }}
    </div>
    @endif

    <!-- Formato Oficial DIF -->
    <div id="formato-oficial" class="bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-200 text-gray-900 space-y-4">
        
        <!-- Encabezado Institucional -->
        <div class="flex flex-col md:flex-row justify-between items-center border-b-2 border-gray-800 pb-4 gap-4">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('img/estado.png') }}" alt="Edomex" class="h-12 w-auto object-contain" onerror="this.style.display='none'">
                <img src="{{ asset('img/difestado.png') }}" alt="DIF Edomex" class="h-11 w-auto object-contain" onerror="this.style.display='none'">
                <img src="{{ asset('img/meex.png') }}" alt="Almoloya" class="h-12 w-auto object-contain" onerror="this.style.display='none'">
                <img src="{{ asset('img/logodif.png') }}" alt="DIF Municipal" class="h-11 w-auto object-contain" onerror="this.style.display='none'">
            </div>

            <div class="text-center md:text-right text-[11px] leading-tight text-gray-700">
                <p class="font-bold text-gray-900 uppercase">Sistema para el Desarrollo Integral de la Familia del Estado de México</p>
                <p class="font-semibold">Dirección de Alimentación y Nutrición Familiar</p>
                <p>Subdirección de Apoyo y Orientación Nutricional Comunitaria</p>
                <p class="font-bold text-difDark mt-0.5">Programa de Desarrollo Social Alimentación Escolar para el Bienestar</p>
            </div>
        </div>

        <!-- Título del Formato -->
        <div class="text-center bg-gray-100 border border-gray-400 py-1.5">
            <h1 class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-gray-900">
                REGISTRO DIARIO DE ENTREGA Y CONSUMO — DESAYUNO ESCOLAR CALIENTE
            </h1>
        </div>

        <!-- Datos Generales Automáticos -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-2 text-[11px] border border-gray-400 p-2.5 bg-gray-50/40">
            <div>
                <span class="font-bold text-gray-600 uppercase">CCT:</span>
                <span class="font-mono font-extrabold text-gray-900 ml-1">{{ $escuela->cct }}</span>
            </div>
            <div>
                <span class="font-bold text-gray-600 uppercase">Municipio:</span>
                <span class="font-semibold text-gray-900 ml-1">ALMOLOYA DE JUÁREZ</span>
            </div>
            <div>
                <span class="font-bold text-gray-600 uppercase">Turno:</span>
                <span class="font-semibold text-gray-900 ml-1">{{ $escuela->turno ?? 'MATUTINO' }}</span>
            </div>
            <div>
                <span class="font-bold text-gray-600 uppercase">Mes:</span>
                <input type="text" value="2026 - Noviembre" class="border-b border-gray-400 bg-transparent font-semibold text-gray-900 px-1 w-28 focus:outline-none">
            </div>
            <div class="md:col-span-2">
                <span class="font-bold text-gray-600 uppercase">Nombre de la Escuela:</span>
                <span class="font-extrabold text-gray-900 ml-1 uppercase">{{ $escuela->nom_escuela }}</span>
            </div>
            <div class="md:col-span-2">
                <span class="font-bold text-gray-600 uppercase">Localidad:</span>
                <span class="font-extrabold text-gray-900 ml-1 uppercase">{{ $escuela->localidad ?? 'CENTRO' }}</span>
            </div>
        </div>

        <!-- Tabla de Alumnos Calientes -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-500 text-[10px]" id="tablaAlumnosCalientes">
                <thead>
                    <tr class="bg-gray-200 text-gray-900 font-bold text-center">
                        <th class="border border-gray-500 px-1.5 py-2">Folio</th>
                        <th class="border border-gray-500 px-1.5 py-2">Grado</th>
                        <th class="border border-gray-500 px-1 py-2">Grupo</th>
                        <th class="border border-gray-500 px-2 py-2 text-left">Apellido Paterno</th>
                        <th class="border border-gray-500 px-2 py-2 text-left">Apellido Materno</th>
                        <th class="border border-gray-500 px-2 py-2 text-left">Nombre(s)</th>
                        @for($dia = 1; $dia <= 20; $dia++)
                            <th class="border border-gray-500 w-6 py-1 text-[9px]">{{ $dia }}</th>
                        @endfor
                        <th class="no-print border border-gray-500 px-1 py-2">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alumnos as $alumno)
                    <tr class="hover:bg-amber-50/40">
                        <td class="border border-gray-400 px-1 py-1.5 text-center font-mono font-semibold">{{ $alumno->folio }}</td>
                        <td class="border border-gray-400 px-1 py-1.5 text-center">{{ $alumno->grado }}</td>
                        <td class="border border-gray-400 px-1 py-1.5 text-center">{{ $alumno->grupo }}</td>
                        <td class="border border-gray-400 px-2 py-1.5 font-medium uppercase">{{ $alumno->apo_part }}</td>
                        <td class="border border-gray-400 px-2 py-1.5 font-medium uppercase">{{ $alumno->ape_mat }}</td>
                        <td class="border border-gray-400 px-2 py-1.5 font-bold text-gray-900 uppercase">{{ $alumno->nombres }}</td>
                        @for($dia = 1; $dia <= 20; $dia++)
                            <td class="border border-gray-400 text-center p-0">
                                <input type="checkbox" class="check-dia w-3.5 h-3.5 accent-difDark cursor-pointer">
                            </td>
                        @endfor
                        <td class="no-print border border-gray-400 text-center p-1 space-x-1">
                            @if(!empty($alumno->id_alumno))
                                <button type="button" onclick='abrirModalEditar(@json($alumno))' class="text-amber-600 hover:text-amber-800 p-1" title="Editar Alumno">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>
                                <button type="button" onclick="eliminarRegistro({{ $alumno->id_alumno }})" class="text-red-600 hover:text-red-800 p-1" title="Eliminar">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            @else
                                <span class="text-gray-300 text-[10px] italic">Vacío</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Firmas Oficiales -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-10 mt-6 pt-4 text-center text-xs border-t border-gray-300">
            <div class="flex flex-col items-center bg-gray-50/40 p-4 rounded-xl border border-gray-200 print:border-none print:bg-transparent print:p-0">
                <div class="relative mb-2">
                    <canvas id="firmaComite" width="260" height="80" class="border border-dashed border-gray-400 rounded-lg bg-white cursor-crosshair touch-none print:border-none"></canvas>
                    <button type="button" onclick="limpiarFirma('firmaComite')" class="no-print absolute top-1 right-1 bg-red-50 hover:bg-red-100 text-red-600 text-[10px] px-2 py-0.5 rounded border border-red-200 transition">Limpiar</button>
                </div>
                <div class="w-64 border-t border-gray-800 pt-1.5 space-y-1">
                    <p class="font-bold text-gray-900 uppercase">Integrante del Comité</p>
                    <input type="text" placeholder="Nombre Completo..." class="w-full text-center text-[11px] font-semibold text-gray-800 bg-transparent border-b border-gray-300 focus:outline-none py-0.5">
                    <input type="text" placeholder="Cargo..." class="w-full text-center text-[10px] text-gray-600 bg-transparent border-b border-gray-300 focus:outline-none py-0.5">
                </div>
            </div>

            <div class="flex flex-col items-center bg-gray-50/40 p-4 rounded-xl border border-gray-200 print:border-none print:bg-transparent print:p-0">
                <div class="relative mb-2">
                    <canvas id="firmaPlantel" width="260" height="80" class="border border-dashed border-gray-400 rounded-lg bg-white cursor-crosshair touch-none print:border-none"></canvas>
                    <button type="button" onclick="limpiarFirma('firmaPlantel')" class="no-print absolute top-1 right-1 bg-red-50 hover:bg-red-100 text-red-600 text-[10px] px-2 py-0.5 rounded border border-red-200 transition">Limpiar</button>
                </div>
                <div class="w-64 border-t border-gray-800 pt-1.5 space-y-1">
                    <p class="font-bold text-gray-900 uppercase">Plantel Escolar</p>
                    <input type="text" placeholder="Nombre Completo..." class="w-full text-center text-[11px] font-semibold text-gray-800 bg-transparent border-b border-gray-300 focus:outline-none py-0.5">
                    <input type="text" placeholder="Cargo..." class="w-full text-center text-[10px] text-gray-600 bg-transparent border-b border-gray-300 focus:outline-none py-0.5">
                </div>
            </div>
        </div>

    </div>
</div>

<!-- MODAL PARA CREAR / EDITAR ALUMNO -->
<div id="modalAlumno" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 relative border border-gray-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4" id="modalTitulo">Registrar Nuevo Alumno</h3>
        
        <form id="formAlumnoModal" action="{{ route('beneficiarios.calientes.alumnos.store') }}" method="POST" class="space-y-3">
            @csrf
            <input type="hidden" name="escuela_id" value="{{ $escuela->id }}">
            <input type="hidden" name="id_alumno" id="inpIdAlumno">

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Folio</label>
                <input type="text" name="folio" id="inpFolio" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600 font-mono">
            </div>

            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Grado</label>
                    <select name="grado" id="inpGrado" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600 bg-white uppercase">
                        <option value="PRIMERO">PRIMERO</option>
                        <option value="SEGUNDO">SEGUNDO</option>
                        <option value="TERCERO">TERCERO</option>
                        <option value="CUARTO">CUARTO</option>
                        <option value="QUINTO">QUINTO</option>
                        <option value="SEXTO">SEXTO</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Grupo</label>
                    <input type="text" name="grupo" id="inpGrupo" value="A" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600 uppercase">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Apellido Paterno</label>
                <input type="text" name="apo_part" id="inpPaterno" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600 uppercase">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Apellido Materno</label>
                <input type="text" name="ape_mat" id="inpMaterno" class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600 uppercase">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nombre(s)</label>
                <input type="text" name="nombres" id="inpNombres" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-amber-600 uppercase">
            </div>

            <div class="mt-6 flex justify-end space-x-2">
                <button type="button" onclick="cerrarModal()" class="px-4 py-2 text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition font-semibold">Cancelar</button>
                <button type="submit" class="px-5 py-2 text-xs bg-amber-600 hover:bg-amber-700 text-white rounded-xl transition shadow font-bold">Guardar Alumno</button>
            </div>
        </form>
    </div>
</div>

<!-- NUEVO MODAL DE ALERTA BONITA PARA LAS FIRMAS -->
<div id="modalAlertaFirma" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center relative border border-gray-100 space-y-4">
        <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto text-xl shadow-inner">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
            <h3 class="text-base font-bold text-gray-800">¡Firmas Requeridas!</h3>
            <p class="text-xs text-gray-500 mt-1">Es necesario registrar tanto la firma del <strong>Integrante del Comité</strong> como la del <strong>Plantel Escolar</strong> para poder imprimir o guardar el documento en PDF.</p>
        </div>
        <button type="button" onclick="cerrarModalAlertaFirma()" class="w-full py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow transition">
            Entendido, firmar ahora
        </button>
    </div>
</div>

<!-- Formulario oculto para eliminar -->
<form id="formEliminarAlumno" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
    @media print {
        .no-print, header, nav, footer { display: none !important; }
        body { background: white !important; }
        #formato-oficial { border: none !important; box-shadow: none !important; padding: 0 !important; }
    }
</style>

<script>
    // Variables para llevar el registro de si el usuario dibujó en los canvas
    let comiteFirmado = false;
    let plantelFirmado = false;

    // Cambio automático de escuela desde el selector superior
    function cambiarEscuela(url) {
        if (url) {
            window.location.href = url;
        }
    }

    function abrirModalCrear() {
        document.getElementById('modalTitulo').innerText = "Registrar Nuevo Alumno";
        document.getElementById('formAlumnoModal').reset();
        document.getElementById('inpIdAlumno').value = "";
        document.getElementById('inpFolio').value = Math.floor(430000 + Math.random() * 900);
        document.getElementById('modalAlumno').classList.remove('hidden');
    }

    function abrirModalEditar(alumno) {
        document.getElementById('modalTitulo').innerText = "Editar Datos del Alumno";
        document.getElementById('inpIdAlumno').value = alumno.id_alumno;
        document.getElementById('inpFolio').value = alumno.folio;
        document.getElementById('inpGrado').value = alumno.grado;
        document.getElementById('inpGrupo').value = alumno.grupo;
        document.getElementById('inpPaterno').value = alumno.apo_part;
        document.getElementById('inpMaterno').value = alumno.ape_mat;
        document.getElementById('inpNombres').value = alumno.nombres;
        document.getElementById('modalAlumno').classList.remove('hidden');
    }

    function cerrarModal() {
        document.getElementById('modalAlumno').classList.add('hidden');
    }

    function cerrarModalAlertaFirma() {
        document.getElementById('modalAlertaFirma').classList.add('hidden');
    }

    function marcarTodos() {
        const filas = document.querySelectorAll('#tablaAlumnosCalientes tbody tr');
        let checksAfectados = [];
        filas.forEach(tr => {
            const tdNombre = tr.querySelector('td:nth-child(6)');
            if (tdNombre && tdNombre.innerText.trim() !== '' && tdNombre.innerText.trim() !== 'Vacío') {
                const checksDeFila = tr.querySelectorAll('.check-dia');
                checksAfectados.push(...checksDeFila);
            }
        });
        const targetChecks = checksAfectados.length > 0 ? checksAfectados : document.querySelectorAll('#tablaAlumnosCalientes tbody tr:first-child .check-dia');
        const todosMarcados = Array.from(targetChecks).every(c => c.checked);
        targetChecks.forEach(c => c.checked = !todosMarcados);
    }

    function eliminarRegistro(idAlumno) {
        if (confirm('¿Estás seguro de eliminar este alumno del padrón?')) {
            const form = document.getElementById('formEliminarAlumno');
            form.action = `/beneficiarios/calientes/alumnos/${idAlumno}`;
            form.submit();
        }
    }

    // Función que valida las firmas antes de mandar a imprimir
    function validarFirmasYImprimir() {
        if (!comiteFirmado || !plantelFirmado) {
            document.getElementById('modalAlertaFirma').classList.remove('hidden');
        } else {
            window.print();
        }
    }

    // Firmas digitales con detección de trazo
    function inicializarFirma(canvasId, tipo) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        let dibujando = false;
        ctx.strokeStyle = '#111827'; ctx.lineWidth = 2; ctx.lineCap = 'round';
        
        function pos(e) {
            const r = canvas.getBoundingClientRect();
            const cx = e.touches ? e.touches[0].clientX : e.clientX;
            const cy = e.touches ? e.touches[0].clientY : e.clientY;
            return { x: cx - r.left, y: cy - r.top };
        }

        function marcarComoFirmado() {
            if (tipo === 'comite') comiteFirmado = true;
            if (tipo === 'plantel') plantelFirmado = true;
        }

        canvas.addEventListener('mousedown', e => { dibujando = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); marcarComoFirmado(); });
        canvas.addEventListener('mousemove', e => { if (!dibujando) return; const p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); });
        window.addEventListener('mouseup', () => dibujando = false);
        
        canvas.addEventListener('touchstart', e => { dibujando = true; const p = pos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); marcarComoFirmado(); e.preventDefault(); }, {passive: false});
        canvas.addEventListener('touchmove', e => { if (!dibujando) return; const p = pos(e); ctx.lineTo(p.x, p.y); ctx.stroke(); e.preventDefault(); }, {passive: false});
        canvas.addEventListener('touchend', () => dibujando = false);
    }

    function limpiarFirma(id) {
        const c = document.getElementById(id);
        c.getContext('2d').clearRect(0, 0, c.width, c.height);
        if (id === 'firmaComite') comiteFirmado = false;
        if (id === 'firmaPlantel') plantelFirmado = false;
    }

    document.addEventListener('DOMContentLoaded', () => {
        inicializarFirma('firmaComite', 'comite');
        inicializarFirma('firmaPlantel', 'plantel');
    });
</script>
@endsection