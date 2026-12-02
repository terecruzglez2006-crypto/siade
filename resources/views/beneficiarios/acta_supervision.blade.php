@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-6 space-y-6 print:py-0 print:max-w-none print:m-0">

    <!-- Botones de Acción (Se ocultan al imprimir) -->
    <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100 print:hidden">
        <div>
            <h1 class="text-sm font-bold text-gray-900">Acta de Supervisión de Desayunador</h1>
            <p class="text-[11px] text-gray-500">Formato oficial con autocompletado, apartados de hechos y firmas digitales.</p>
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
    <div id="hojaImpresion" class="relative bg-white p-8 sm:p-12 rounded-2xl shadow-sm border border-gray-100 text-gray-900 text-[10px] leading-tight print:shadow-none print:border-none print:p-6 space-y-4 font-sans overflow-hidden" style="background-image: linear-gradient(rgba(255,255,255,0.92), rgba(255,255,255,0.92)), url('{{ asset('img/fondo.jpg') }}'); background-size: cover; background-position: center;">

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
                <p>Programa de Desarrollo Social "Alimentación Escolar para el Bienestar"</p>
                <p class="font-semibold text-gray-800">Departamento de Desayunos Comunitarios</p>
                <p class="text-gray-500 font-mono pt-1">FO200C0101040301L/404/2026</p>
            </div>
        </div>

        <!-- Título -->
        <div class="text-center pt-1">
            <h2 class="font-black text-xs uppercase tracking-wider text-gray-900">
                ACTA DE SUPERVISIÓN DE DESAYUNADOR
            </h2>
        </div>

        <!-- Cuerpo Legal del Acta -->
        <form class="space-y-3 text-justify">
            
            <div class="flex flex-wrap items-end gap-1.5 leading-loose">
                <span>En el municipio de (1)</span>
                <input type="text" id="inputMunicipio" value="Almoloya de Juárez" class="w-36 border-b border-gray-600 bg-transparent font-bold px-1 focus:outline-none">
                <span>Estado de México, siendo las (2)</span>
                <input type="text" value="10:00" class="w-14 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                <span>horas del día (3)</span>
                <input type="text" value="{{ date('d') }}" class="w-8 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                <span>del mes de (4)</span>
                <input type="text" value="Noviembre" class="w-20 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                <span>de (5) 20</span>
                <input type="text" value="{{ date('y') }}" class="w-8 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                <span>encontrándose reunidos en las instalaciones que ocupa el desayunador escolar de la escuela (6)</span>
                
                <input type="text" id="inputNombreEscuela" placeholder="Nombre de la escuela..." class="flex-1 min-w-[220px] border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none uppercase">
                
                <span>con clave C.C.T (7)</span>
                <input type="text" id="inputCct" placeholder="CCT" class="w-28 border-b border-gray-600 px-1 font-bold bg-transparent font-mono uppercase focus:outline-none">
                
                <span>ubicada en: (8)</span>
                <input type="text" id="inputLocalidad" placeholder="Localidad / Ubicación..." class="flex-1 min-w-[200px] border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none uppercase">
                
                <span>y estando presentes por parte de la institución educativa los CC. (9)</span>
                <input type="text" placeholder="Nombres de representantes del plantel..." class="w-full border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none">
                
                <span>por parte del comité comunitario: (10)</span>
                <input type="text" placeholder="Nombres del comité comunitario..." class="w-full border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none">
            </div>

            <div class="flex flex-wrap items-end gap-1.5 leading-loose pt-1">
                <span>Por el Sistema Municipal los CC. (11)</span>
                <input type="text" placeholder="Representantes del Sistema Municipal DIF..." class="flex-1 min-w-[250px] border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none">
                <span>y por parte del Sistema para el Desarrollo Integral de la Familia del Estado de México: (12)</span>
                <input type="text" placeholder="Personal del SEDIF..." class="w-full border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none">
            </div>

            <!-- Apartado de Hechos -->
            <div class="pt-2 space-y-1">
                <p class="font-bold text-center uppercase tracking-wider text-gray-900">Se levanta la presente acta en donde se relatan los siguientes:</p>
                <div class="text-center font-black uppercase text-xs text-gray-800 pb-1">- H E C H O S - (13)</div>
                
                <!-- Líneas de redacción de hechos -->
                <div class="space-y-2">
                    <input type="text" placeholder="1. Descripción de la supervisión..." class="w-full border-b border-gray-400 py-1 bg-transparent focus:outline-none text-[10px]">
                    <input type="text" placeholder="2. Estado de insumos y mobiliario..." class="w-full border-b border-gray-400 py-1 bg-transparent focus:outline-none text-[10px]">
                    <input type="text" placeholder="3. Observaciones y acuerdos..." class="w-full border-b border-gray-400 py-1 bg-transparent focus:outline-none text-[10px]">
                    <input type="text" placeholder="4. Verificación de higiene y preparación..." class="w-full border-b border-gray-400 py-1 bg-transparent focus:outline-none text-[10px]">
                </div>
            </div>

            <!-- Asistentes -->
            <div class="pt-1 flex items-center gap-2">
                <span class="font-bold uppercase">ASISTENTES:</span>
                <input type="text" placeholder="Nombres de asistentes adicionales..." class="flex-1 border-b border-gray-600 bg-transparent px-1 focus:outline-none">
            </div>

            <!-- Párrafo final y bloques de firmas -->
            <div class="pt-2 space-y-3">
                <div class="flex flex-wrap items-end gap-1.5 leading-loose">
                    <span>No habiendo nada más que agregar, se da por concluida la presente, siendo las (14)</span>
                    <input type="text" value="11:30" class="w-16 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>horas, del mismo día de su inicio, firmando de conformidad al calce los que en ella intervinieron:</span>
                </div>

                <!-- Cuatro Bloques de Firmas -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                    
                    <!-- 1. Comité Comunitario -->
                    <div class="space-y-1 text-center border p-3 rounded-xl bg-gray-50/50">
                        <p class="font-bold text-gray-900 uppercase text-[9.5px]">COMITÉ COMUNITARIO</p>
                        <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-14 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                            <canvas id="canvas-firma-1" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                            <span id="placeholder-firma-1" class="text-[7.5px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                        </div>
                        <button type="button" onclick="limpiarCanvas('canvas-firma-1', 'placeholder-firma-1')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                        <input type="text" placeholder="Nombre completo..." class="w-full border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none text-[9px]">
                        <p class="text-[8px] text-gray-700 font-semibold">Nombre, firma y cargo (15)</p>
                    </div>

                    <!-- 2. Centro Escolar -->
                    <div class="space-y-1 text-center border p-3 rounded-xl bg-gray-50/50">
                        <p class="font-bold text-gray-900 uppercase text-[9.5px]">POR PARTE DEL CENTRO ESCOLAR</p>
                        <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-14 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                            <canvas id="canvas-firma-2" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                            <span id="placeholder-firma-2" class="text-[7.5px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                        </div>
                        <button type="button" onclick="limpiarCanvas('canvas-firma-2', 'placeholder-firma-2')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                        <input type="text" placeholder="Nombre completo..." class="w-full border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none text-[9px]">
                        <p class="text-[8px] text-gray-700 font-semibold">Nombre, firma y cargo (16)</p>
                    </div>

                    <!-- 3. Sistema Municipal -->
                    <div class="space-y-1 text-center border p-3 rounded-xl bg-gray-50/50">
                        <p class="font-bold text-gray-900 uppercase text-[9.5px]">POR EL SISTEMA MUNICIPAL</p>
                        <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-14 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                            <canvas id="canvas-firma-3" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                            <span id="placeholder-firma-3" class="text-[7.5px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                        </div>
                        <button type="button" onclick="limpiarCanvas('canvas-firma-3', 'placeholder-firma-3')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                        <input type="text" placeholder="Nombre completo..." class="w-full border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none text-[9px]">
                        <p class="text-[8px] text-gray-700 font-semibold">Nombre, firma y cargo (17)</p>
                    </div>

                    <!-- 4. DIF Estado de México -->
                    <div class="space-y-1 text-center border p-3 rounded-xl bg-gray-50/50">
                        <p class="font-bold text-gray-900 uppercase text-[9.5px]">POR PARTE DEL DIF ESTADO DE MÉXICO</p>
                        <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-14 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                            <canvas id="canvas-firma-4" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                            <span id="placeholder-firma-4" class="text-[7.5px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                        </div>
                        <button type="button" onclick="limpiarCanvas('canvas-firma-4', 'placeholder-firma-4')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                        <input type="text" placeholder="Nombre completo..." class="w-full border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none text-[9px]">
                        <p class="text-[8px] text-gray-700 font-semibold">Nombre, firma y cargo (18)</p>
                    </div>

                </div>
            </div>

        </form>
    </div>

</div>

<!-- CSS para Impresión Limpia (Hoja Única Vertical Carta) -->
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
            padding: 8mm !important;
            width: 100% !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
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
        for(let i = 1; i <= 4; i++) {
            inicializarCanvas('canvas-firma-' + i, 'placeholder-firma-' + i);
        }
    });
</script>
@endsection