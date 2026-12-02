@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6 space-y-6 print:py-0 print:max-w-none print:m-0">

    <!-- Botones de Acción (Se ocultan al imprimir) -->
    <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100 print:hidden">
        <div>
            <h1 class="text-sm font-bold text-gray-900">Minuta de Reunión de Comités</h1>
            <p class="text-[11px] text-gray-500">Formato oficial idéntico al PDF con autocompletado, acuerdos y lista de asistentes.</p>
        </div>
        <button onclick="window.print()" class="inline-flex items-center gap-1.5 bg-gray-900 hover:bg-black text-white font-semibold text-xs px-4 py-2 rounded-lg shadow-sm transition">
            <i class="fa-solid fa-print"></i> Imprimir / Guardar PDF
        </button>
    </div>

    <!-- SELECTOR DE ESCUELA (Oculto al imprimir) -->
    <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl print:hidden flex flex-col sm:flex-row items-center gap-4">
        <label class="text-xs font-bold text-amber-900 uppercase whitespace-nowrap">Seleccionar Escuela del Padrón:</label>
        <select id="selectEscuela" class="w-full bg-white border border-amber-300 font-bold text-gray-900 text-xs px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
            <option value="">-- SELECCIONE UNA ESCUELA --</option>
            @foreach($escuelas as $esc)
                <option value="{{ $esc->id }}" 
                        data-cct="{{ $esc->cct }}" 
                        data-localidad="{{ $esc->localidad ?? 'ALMOLOYA DE JUÁREZ' }}" 
                        data-municipio="Almoloya de Juárez">
                    {{ $esc->nom_escuela }} (CCT: {{ $esc->cct }})
                </option>
            @endforeach
        </select>
    </div>

    <!-- DOCUMENTO OFICIAL CON MARCA DE AGUA (fondo.jpg) -->
    <div id="hojaImpresion" class="relative bg-white p-8 sm:p-12 rounded-2xl shadow-sm border border-gray-100 text-gray-900 text-[9.5px] leading-tight print:shadow-none print:border-none print:p-6 space-y-6 font-sans overflow-hidden" style="background-image: linear-gradient(rgba(255,255,255,0.92), rgba(255,255,255,0.92)), url('{{ asset('img/fondo.jpg') }}'); background-size: cover; background-position: center;">

        <!-- ================= PÁGINA 1 ================= -->
        <div class="space-y-4 pb-8 border-b-2 border-gray-300 page-break">
            
            <!-- Encabezado Institucional -->
            <div class="flex justify-between items-start border-b border-gray-300 pb-3">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/estado.png') }}" alt="Gobierno Edomex" class="h-10 object-contain">
                    <img src="{{ asset('img/meex.png') }}" alt="MeeX" class="h-8 object-contain">
                    <img src="{{ asset('img/difestado.png') }}" alt="DIF Estado de México" class="h-10 object-contain">
                </div>
                <div class="text-right text-[7px] text-gray-600 space-y-0.5 font-medium">
                    <p class="font-bold text-gray-900 text-[8px]">Sistema para el Desarrollo Integral de la Familia del Estado de México</p>
                    <p>Dirección de Alimentación y Nutrición Familiar</p>
                    <p>Subdirección de Apoyo y Orientación Nutricional Comunitaria</p>
                    <p class="font-semibold text-gray-800">Programa de Desarrollo Social "Alimentación Escolar para el Bienestar"</p>
                    <p class="text-amber-800 font-bold">DESAYUNO ESCOLAR CALIENTE</p>
                </div>
            </div>

            <!-- Título -->
            <div class="text-center pt-1">
                <h2 class="font-black text-xs uppercase tracking-wider text-gray-900 bg-amber-50 py-1.5 border border-amber-200">
                    MINUTA DE REUNION
                </h2>
            </div>

            <!-- Cuerpo Legal e Inputs de Datos -->
            <div class="space-y-3 text-justify">
                <div class="flex flex-wrap items-end gap-1.5 leading-loose">
                    <span>En el Municipio de (1)</span>
                    <input type="text" id="inputMunicipio" value="Almoloya de Juárez" class="w-36 border-b border-gray-600 bg-transparent font-bold px-1 focus:outline-none">
                    <span>Estado de México, siendo las (2)</span>
                    <input type="text" value="10:00" class="w-14 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>horas del día (3)</span>
                    <input type="text" value="{{ date('d') }}" class="w-8 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>del mes de (4)</span>
                    <input type="text" value="Noviembre" class="w-20 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>de 20(5)</span>
                    <input type="text" value="{{ date('y') }}" class="w-8 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>encontrándose reunidos en las instalaciones que ocupa El (La) (6)</span>
                    <input type="text" value="Centro Escolar" class="flex-1 min-w-[200px] border-b border-gray-600 bg-transparent font-bold px-1 focus:outline-none">
                </div>

                <!-- Casillas de SMDIF y Niveles -->
                <div class="flex flex-wrap items-center gap-6 pt-1">
                    <label class="flex items-center gap-1.5 font-bold cursor-pointer"><input type="checkbox" checked class="rounded"> SMDIF</label>
                    <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" class="rounded"> Jardín de Niños</label>
                    <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" checked class="rounded"> Primaria</label>
                    <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" class="rounded"> Secundaria</label>
                    <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" class="rounded"> CAM</label>
                </div>

                <div class="flex flex-wrap items-end gap-1.5 leading-loose pt-1">
                    <span>Nombre de la Escuela (7)</span>
                    <input type="text" id="inputNombreEscuela" placeholder="Nombre de la escuela..." class="flex-1 min-w-[220px] border-b border-gray-600 bg-transparent font-bold px-1 uppercase focus:outline-none">
                    <span>Con Clave (8):</span>
                    <input type="text" id="inputCct" placeholder="CCT" class="w-28 border-b border-gray-600 bg-transparent font-mono font-bold uppercase px-1 focus:outline-none">
                    <span>Ubicada en: (9)</span>
                    <input type="text" id="inputLocalidad" placeholder="Localidad..." class="flex-1 min-w-[200px] border-b border-gray-600 bg-transparent font-bold px-1 uppercase focus:outline-none">
                    <span>y estando presentes los C. (10)</span>
                    <input type="text" placeholder="Nombres de presentes..." class="w-full border-b border-gray-600 bg-transparent font-bold px-1 focus:outline-none">
                    <span>Personal de la Institución Educativa; (11)</span>
                    <input type="text" placeholder="Personal docente/directivo..." class="w-full border-b border-gray-600 bg-transparent font-bold px-1 focus:outline-none">
                    <span>Por el Sistema Municipal, y por parte del Sistema para el Desarrollo Integral de la Familia del Estado de México (DIFEM) C. (12)</span>
                    <input type="text" placeholder="Personal del DIFEM / SMDIF..." class="w-full border-b border-gray-600 bg-transparent font-bold px-1 focus:outline-none">
                </div>
            </div>

            <!-- HECHOS -->
            <div class="space-y-2 pt-2">
                <p class="font-bold uppercase text-center text-gray-900 bg-gray-50 py-1">Se levanta la Presente Minuta de Reunión en donde se llevaron a cabo los siguientes:</p>
                <div class="text-center font-black uppercase text-xs text-gray-800">- H E C H O S -</div>

                <div class="space-y-2 pt-1">
                    <div class="flex items-center gap-2">
                        <span class="font-bold">1.- La Reunión se realiza con: (13)</span>
                    </div>
                    <div class="flex flex-wrap gap-6 pl-4 font-medium">
                        <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" checked class="rounded"> Padres de Familia</label>
                        <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" checked class="rounded"> Personal Docente</label>
                        <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" class="rounded"> Personal Directivo</label>
                        <label class="flex items-center gap-1.5 cursor-pointer"><input type="checkbox" class="rounded"> Personal del SMDIF</label>
                    </div>

                    <div class="space-y-1 pt-1">
                        <span class="font-bold">2.- Explicar el motivo de la reunión (14):</span>
                        <input type="text" value="Organización e integración del comité, entrega de insumos y lineamientos del programa de desayunos calientes." class="w-full border-b border-gray-400 bg-transparent px-1 focus:outline-none text-[9.5px]">
                    </div>

                    <div class="space-y-2 pt-1 border-t border-gray-200">
                        <span class="font-bold">3.- Acuerdos a los que se llegó con los presentes en la reunión:</span>
                        
                        <div class="flex items-center gap-2 pl-2">
                            <span>Cuota de Recuperación: (15) $</span>
                            <input type="text" value="0.00" class="w-20 border-b border-gray-400 bg-transparent font-semibold text-center focus:outline-none">
                            <span>que deberá ser entregada al comité los días (16):</span>
                            <input type="text" value="Lunes de cada semana" class="flex-1 border-b border-gray-400 bg-transparent px-1 font-semibold focus:outline-none">
                        </div>

                        <div class="space-y-1 pl-2">
                            <span class="font-bold">Horarios de entrega y consumo del Desayuno Escolar (17):</span>
                            <input type="text" value="De 8:00 a 9:30 horas, al inicio de la jornada escolar." class="w-full border-b border-gray-400 bg-transparent px-1 font-semibold focus:outline-none">
                        </div>

                        <p class="pl-2 font-medium">
                            Entregar al SMDIF el "Formato de registro del consumo diario de Desayuno Escolar" durante los primeros 5 días del mes posterior a la entrega.
                        </p>

                        <div class="space-y-1 pl-2">
                            <span class="font-bold">Otros (18):</span>
                            <input type="text" placeholder="Acuerdos adicionales..." class="w-full border-b border-gray-400 bg-transparent px-1 focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-end gap-1.5 leading-loose pt-2">
                <span>Sin otro asunto que agregar, se da por concluida la presente, siendo las (19)</span>
                <input type="text" value="12:00" class="w-16 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                <span>horas, del mismo día de su inicio, firmando de conformidad al calce los que en ella Intervienen.</span>
            </div>

            <div class="text-right text-[8px] text-gray-500 font-semibold">Página 1 de 2</div>
        </div>

        <!-- ================= PÁGINA 2 (VALIDACIONES Y FIRMAS) ================= -->
        <div class="space-y-4 pb-8 border-b-2 border-gray-300 page-break">
            <h3 class="font-black text-xs uppercase text-center text-gray-900 bg-amber-50 py-1.5 border border-amber-200">
                VALIDACIÓN DE LA MINUTA DE REUNIÓN
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 pt-2">
                <!-- 1. Validado por Escuela (20) -->
                <div class="space-y-1 text-center border p-3 rounded-xl bg-gray-50">
                    <p class="font-bold text-gray-900 uppercase text-[9px]">VALIDADO POR ESCUELA (20)</p>
                    <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-14 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                        <canvas id="canvas-val-1" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                        <span id="placeholder-val-1" class="text-[7.5px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                    </div>
                    <button type="button" onclick="limpiarCanvas('canvas-val-1', 'placeholder-val-1')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                    <input type="text" placeholder="Nombre, cargo y firma..." class="w-full border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none text-[9px]">
                </div>

                <!-- 2. Validado por SMDIF (21) -->
                <div class="space-y-1 text-center border p-3 rounded-xl bg-gray-50">
                    <p class="font-bold text-gray-900 uppercase text-[9px]">VALIDADO POR SMDIF (21)</p>
                    <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-14 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                        <canvas id="canvas-val-2" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                        <span id="placeholder-val-2" class="text-[7.5px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                    </div>
                    <button type="button" onclick="limpiarCanvas('canvas-val-2', 'placeholder-val-2')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                    <input type="text" placeholder="Nombre, cargo y firma..." class="w-full border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none text-[9px]">
                    <div class="h-8 border border-dashed border-gray-400 rounded flex items-center justify-center text-[7.5px] text-gray-500 font-bold mt-1">
                        SELLO
                    </div>
                </div>

                <!-- 3. Validado por Comité (22) -->
                <div class="space-y-1 text-center border p-3 rounded-xl bg-gray-50">
                    <p class="font-bold text-gray-900 uppercase text-[9px]">VALIDADO POR COMITÉ (22)</p>
                    <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-14 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                        <canvas id="canvas-val-3" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                        <span id="placeholder-val-3" class="text-[7.5px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                    </div>
                    <button type="button" onclick="limpiarCanvas('canvas-val-3', 'placeholder-val-3')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                    <input type="text" placeholder="Nombre, cargo y firma..." class="w-full border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none text-[9px]">
                </div>
            </div>

            <div class="text-right text-[8px] text-gray-500 font-semibold">Página 2 de 2</div>
        </div>

        <!-- ================= PÁGINA 3 (LISTA DE ASISTENTES) ================= -->
        <div class="space-y-4 pt-2">
            <h3 class="font-black text-xs uppercase text-center text-gray-900 bg-amber-50 py-1.5 border border-amber-200">
                LISTA DE ASISTENTES (23)
            </h3>
            <p class="text-[9px] text-gray-600 text-center font-medium">Registro de madres, padres de familia y participantes en la asamblea de constitución del comité.</p>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-400 text-[9px]">
                    <thead>
                        <tr class="bg-gray-100 font-bold text-center uppercase">
                            <th class="border border-gray-400 p-1.5 w-10">No.</th>
                            <th class="border border-gray-400 p-1.5 w-1/2">NOMBRE COMPLETO</th>
                            <th class="border border-gray-400 p-1.5 w-5/12">FIRMA / RÚBRICA</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for($i = 1; $i <= 10; $i++)
                        <tr>
                            <td class="border border-gray-400 p-1.5 text-center font-bold bg-gray-50">{{ $i }}</td>
                            <td class="border border-gray-400 p-1">
                                <input type="text" placeholder="Nombre del asistente..." class="w-full border-b border-gray-300 bg-transparent py-1 px-1 focus:outline-none text-[9px]">
                            </td>
                            <td class="border border-gray-400 p-1 relative h-10">
                                <canvas id="canvas-asis-{{ $i }}" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                                <span id="placeholder-asis-{{ $i }}" class="text-[7px] text-gray-400 pointer-events-none absolute inset-0 flex items-center justify-center print:hidden">Firme aquí</span>
                            </td>
                        </tr>
                        @endfor
                    </tbody>
                </table>
            </div>

            <div class="text-right text-[8px] text-gray-500 font-semibold">Página 3 de 3</div>
        </div>

    </div>

</div>

<!-- CSS para Impresión Limpia (Vertical Carta con Saltos de Página) -->
<style>
    @media print {
        nav, header, footer, aside, .print\:hidden {
            display: none !important;
        }
        body, html {
            background-color: white !important;
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        #hojaImpresion {
            display: block !important;
            box-shadow: none !important;
            border: none !important;
            margin: 0 !important;
            padding: 5mm !important;
            width: 100% !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .page-break {
            page-break-after: always;
            break-after: page;
        }
        @page {
            size: letter portrait !important;
            margin: 5mm !important;
        }
    }
</style>

<!-- Script de Autocompletado y Dibujo Digital en Canvas -->
<script>
    document.getElementById('selectEscuela').addEventListener('change', function() {
        let option = this.options[this.selectedIndex];
        if(this.value) {
            let nombreEscuela = option.text.split(' (CCT:')[0];
            document.getElementById('inputNombreEscuela').value = nombreEscuela;
            document.getElementById('inputCct').value = option.getAttribute('data-cct');
            document.getElementById('inputLocalidad').value = option.getAttribute('data-localidad');
            document.getElementById('inputMunicipio').value = option.getAttribute('data-municipio');
        } else {
            document.getElementById('inputNombreEscuela').value = '';
            document.getElementById('inputCct').value = '';
            document.getElementById('inputLocalidad').value = '';
        }
    });

    function inicializarCanvas(canvasId, placeholderId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const placeholder = document.getElementById(placeholderId);

        canvas.width = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;

        let dibujando = false;

        function obtenerPosicion(e) {
            const rect = canvas.getBoundingClientRect();
            let clientX = e.clientX;
            let clientY = e.clientY;
            if (e.touches && e.touches.length > 0) {
                clientX = e.touches[0].clientX;
                clientY = e.touches[0].clientY;
            }
            return {
                x: clientX - rect.left,
                y: clientY - rect.top
            };
        }

        function empezarTrazo(e) {
            dibujando = true;
            if(placeholder) placeholder.style.display = 'none';
            const pos = obtenerPosicion(e);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
            e.preventDefault();
        }

        function dibujar(e) {
            if (!dibujando) return;
            const pos = obtenerPosicion(e);
            ctx.lineTo(pos.x, pos.y);
            ctx.strokeStyle = '#000000';
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.stroke();
            e.preventDefault();
        }

        function terminarTrazo() {
            dibujando = false;
        }

        canvas.addEventListener('mousedown', empezarTrazo);
        canvas.addEventListener('mousemove', dibujar);
        canvas.addEventListener('mouseup', terminarTrazo);
        canvas.addEventListener('mouseleave', terminarTrazo);

        canvas.addEventListener('touchstart', empezarTrazo, { passive: false });
        canvas.addEventListener('touchmove', dibujar, { passive: false });
        canvas.addEventListener('touchend', terminarTrazo);
    }

    function limpiarCanvas(canvasId, placeholderId) {
        const canvas = document.getElementById(canvasId);
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        const placeholder = document.getElementById(placeholderId);
        if(placeholder) placeholder.style.display = 'block';
    }

    window.addEventListener('DOMContentLoaded', () => {
        // Canvas de validaciones
        for(let i = 1; i <= 3; i++) {
            inicializarCanvas('canvas-val-' + i, 'placeholder-val-' + i);
        }
        // Canvas de asistentes
        for(let i = 1; i <= 10; i++) {
            inicializarCanvas('canvas-asis-' + i, 'placeholder-asis-' + i);
        }
    });
</script>
@endsection