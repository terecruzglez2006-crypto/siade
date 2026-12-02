@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-4 space-y-4 print:py-0 print:max-w-none print:m-0">

    <!-- Botones de Acción (Se ocultan al imprimir) -->
    <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100 print:hidden">
        <div>
            <h1 class="text-sm font-bold text-gray-900">Acta de Inicio y/o Cierre de Desayunadores Comunitarios</h1>
            <p class="text-[11px] text-gray-500">Formato oficial ajustado para impresión en hoja única con fondo institucional.</p>
        </div>
        <button onclick="window.print()" class="inline-flex items-center gap-1.5 bg-gray-900 hover:bg-black text-white font-semibold text-xs px-4 py-2 rounded-lg shadow-sm transition">
            <i class="fa-solid fa-print"></i> Imprimir / Guardar PDF
        </button>
    </div>

    <!-- SELECTOR DE ESCUELA (Oculto al imprimir) -->
    <div class="bg-amber-50 border border-amber-200 p-3 rounded-xl print:hidden flex flex-col sm:flex-row items-center gap-4">
        <label class="text-xs font-bold text-amber-900 uppercase whitespace-nowrap">Seleccionar Escuela del Padrón:</label>
        <select id="selectEscuela" class="w-full bg-white border border-amber-300 font-bold text-gray-900 text-xs px-3 py-2 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
            <option value="">-- SELECCIONE UNA ESCUELA --</option>
            @foreach($escuelas as $esc)
                <option value="{{ $esc->id }}" 
                        data-cct="{{ $esc->cct }}" 
                        data-localidad="{{ $esc->localidad ?? 'ALMOLOYA DE JUÁREZ' }}" 
                        data-municipio="Almoloya de Juárez" 
                        data-beneficiarios="{{ $esc->beneficiarios }}">
                    {{ $esc->nom_escuela }} (CCT: {{ $esc->cct }})
                </option>
            @endforeach
        </select>
    </div>

    <!-- DOCUMENTO OFICIAL CON FONDO CLARO Y NÍTIDO (fondo.jpg) -->
    <div id="hojaImpresion" class="relative bg-white p-6 sm:p-10 rounded-2xl shadow-sm border border-gray-100 text-gray-900 text-[10.55px] leading-tight print:shadow-none print:border-none print:p-4 space-y-3 font-sans overflow-hidden">

        <!-- IMAGEN DE FONDO (MARCA DE AGUA CON MAYOR VISIBILIDAD AL 25%) -->
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-0 overflow-hidden">
            <img src="{{ asset('img/fondo.jpg') }}" alt="Fondo Institucional" class="w-4/5 h-4/5 object-contain opacity-100 print:opacity-70">
        </div>

        <!-- Contenido principal sobre el fondo -->
        <div class="relative z-10 space-y-3">

            <!-- LOGOS INSTITUCIONALES OFICIALES -->
            <div class="flex flex-col sm:flex-row justify-between items-start gap-2 border-b border-gray-300 pb-2">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('img/estado.png') }}" alt="Gobierno del Estado de México" class="h-9 object-contain">
                    <img src="{{ asset('img/meex.png') }}" alt="MeeX" class="h-7 object-contain">
                    <img src="{{ asset('img/difestado.png') }}" alt="DIF Estado de México" class="h-9 object-contain">
                </div>
                <div class="text-right text-[7px] text-gray-600 space-y-0 leading-none font-medium">
                    <p class="font-bold text-gray-900 text-[7.5px]">Sistema para el Desarrollo Integral de la Familia del Estado de México</p>
                    <p>Dirección de Alimentación y Nutrición Familiar</p>
                    <p>Subdirección de Apoyo y Orientación Nutricional Comunitaria</p>
                    <p class="font-semibold text-gray-800">Programa de Desarrollo Social "Alimentación Escolar para el Bienestar"</p>
                    <p>Desayuno Escolar Comunitario</p>
                </div>
            </div>

            <!-- TÍTULO DEL ACTA -->
            <div class="text-center pt-1 pb-0.5">
                <h2 class="font-black text-xs sm:text-[13px] uppercase tracking-wide text-gray-900">
                    ACTA DE INICIO Y/O CIERRE DE DESAYUNADORES COMUNITARIOS
                </h2>
            </div>

            <!-- CUERPO LEGAL DEL ACTA CON NÚMEROS (1) al (9) -->
            <form id="formActa" class="space-y-2.5 text-justify">
                
                <div class="flex flex-wrap items-end gap-1 leading-snug">
                    <span>Siendo las (1) hrs.</span>
                    <input type="text" value="10:00" class="w-12 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>del día (2)</span>
                    <input type="text" value="{{ date('d') }}" class="w-8 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>del mes de (3)</span>
                    <input type="text" value="Noviembre" class="w-20 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>del (4)</span>
                    <input type="text" value="{{ date('Y') }}" class="w-12 text-center border-b border-gray-600 bg-transparent font-bold focus:outline-none">
                    <span>y estando presentes las personas integrantes del Comité Comunitario, responsables de la operación del Programa de Desarrollo Social "Alimentación Escolar para el Bienestar" con Desayunos Calientes, mismo que beneficia al Centro escolar denominado (5)</span>
                    
                    <!-- (5) Centro Escolar -->
                    <input type="text" id="inputNombreEscuela" placeholder="Nombre de la escuela..." class="flex-1 min-w-[180px] border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none uppercase">
                    
                    <span>con clave de centro de trabajo (6)</span>
                    <!-- (6) CCT -->
                    <input type="text" id="inputCct" placeholder="CCT" class="w-24 border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none font-mono uppercase">
                    
                    <span>y un total de (7)</span>
                    <!-- (7) Beneficiarios -->
                    <input type="text" id="inputBeneficiarios" placeholder="00" class="w-10 text-center border-b border-gray-600 font-bold bg-transparent focus:outline-none text-amber-800">
                    <span>personas beneficiarias; ubicado en la comunidad de (8)</span>
                    
                    <!-- (8) Localidad -->
                    <input type="text" id="inputLocalidad" placeholder="Localidad" class="w-32 border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none uppercase">
                    
                    <span>del Municipio de (9)</span>
                    <!-- (9) Municipio -->
                    <input type="text" id="inputMunicipio" value="Almoloya de Juárez" class="w-32 border-b border-gray-600 px-1 font-bold bg-transparent focus:outline-none">
                    
                    <span>se levanta la presente acta con la finalidad de:</span>
                </div>

                <!-- (10, 11, 12) CASILLAS OFICIALES -->
                <div class="space-y-1 py-0.5 pl-2">
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" class="mt-0.5 w-3 h-3 text-black rounded border-gray-400 focus:ring-0">
                        <span class="text-gray-900 font-medium text-[10px]"><strong>(10)</strong> Dar inicio a las actividades del Desayunador Comunitario durante los días hábiles del ciclo escolar</span>
                    </label>
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" class="mt-0.5 w-3 h-3 text-black rounded border-gray-400 focus:ring-0">
                        <span class="text-gray-900 font-medium text-[10px]"><strong>(11)</strong> Cerrar temporalmente el Desayunador Comunitario, por periodo vacacional</span>
                    </label>
                    <label class="flex items-start gap-2 cursor-pointer">
                        <input type="checkbox" class="mt-0.5 w-3 h-3 text-black rounded border-gray-400 focus:ring-0">
                        <span class="text-gray-900 font-medium text-[10px]"><strong>(12)</strong> Cerrar definitivamente el Desayunador Comunitario</span>
                    </label>
                </div>

                <p class="text-[10px]">
                    Comprometiéndose a su vez al resguardo de los bienes muebles y abarrotes que permanecerán en dicho Desayunador.
                </p>

                <p class="pt-0.5 text-[10px]">
                    Se levanta la presente acta para los usos a que tenga lugar, firmando al calce los que en ella intervienen.
                </p>

                <!-- SECCIÓN DE FIRMAS COMPACTAS PARA UNA SOLA HOJA -->
                <div class="pt-2 space-y-2">
                    
                    <!-- Encabezados Nombre / Firma -->
                    <div class="flex justify-end gap-10 font-extrabold text-gray-900 text-[10px] pr-12 mb-0.5">
                        <div class="w-40 text-center">Nombre</div>
                        <div class="w-40 text-center">Firma Digital / Rúbrica</div>
                    </div>

                    @php
                        $firmantes = [
                            ["id" => "pres", "label" => "Presidente (13)"],
                            ["id" => "tes", "label" => "Tesorero (14)"],
                            ["id" => "nut", "label" => "Nutrición y Ed. Alimentary (15)"],
                            ["id" => "cal", "label" => "Calidad Alimentaria (16)"],
                            ["id" => "vig", "label" => "Vigilancia Nutricional (17)"],
                            ["id" => "hue", "label" => "Huerto Escolar (18)"]
                        ];
                    @endphp

                    <!-- Renglones con Canvas Interactivos Compactos -->
                    @foreach($firmantes as $f)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 pt-1.5 border-b border-gray-100 pb-1">
                        <div class="w-full sm:w-1/3 font-bold text-gray-800 text-[9.5px]">
                            {{ $f['label'] }}
                        </div>
                        <div class="flex items-center gap-3 w-full sm:w-2/3 justify-end">
                            <!-- Input de Nombre -->
                            <div class="w-1/2">
                                <input type="text" placeholder="Nombre..." class="w-full border-b border-gray-400 py-0.5 bg-transparent focus:outline-none focus:border-amber-600 text-[10px]">
                            </div>
                            <!-- Lienzo (Canvas) para Firma -->
                            <div class="w-1/2 relative flex items-center">
                                <div class="border-b-2 border-dashed border-amber-500 w-full bg-white/90 rounded h-10 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                                    <canvas id="canvas-{{ $f['id'] }}" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                                    <span id="placeholder-{{ $f['id'] }}" class="text-[8px] text-gray-400 pointer-events-none absolute print:hidden">Firme aquí</span>
                                </div>
                                <button type="button" onclick="limpiarCanvas('canvas-{{ $f['id'] }}', 'placeholder-{{ $f['id'] }}')" class="absolute -right-6 text-gray-400 hover:text-red-600 print:hidden" title="Limpiar">
                                    <i class="fa-solid fa-rotate-left text-[10px]"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <!-- Vo. Bo. Directores y DIF Municipal -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-3">
                        <div class="space-y-1 text-center border-t border-dashed border-gray-300 pt-2">
                            <p class="font-bold text-gray-900 text-[10px]">Vo. Bo.</p>
                            <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white/90 rounded h-12 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                                <canvas id="canvas-dir" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                                <span id="placeholder-dir" class="text-[8px] text-gray-400 pointer-events-none absolute print:hidden">Firma Director(a)</span>
                            </div>
                            <button type="button" onclick="limpiarCanvas('canvas-dir', 'placeholder-dir')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                            <input type="text" placeholder="Nombre Director(a)..." class="w-4/5 mx-auto border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none focus:border-amber-600 text-[9px]">
                            <p class="text-[8px] text-gray-700 leading-none">
                                Centro Escolar<br>
                                <span class="font-semibold">Nombre, firma y sello Director (a) (19)</span>
                            </p>
                        </div>
                        <div class="space-y-1 text-center border-t border-dashed border-gray-300 pt-2">
                            <p class="font-bold text-gray-900 text-[10px]">Vo. Bo.</p>
                            <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white/90 rounded h-12 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                                <canvas id="canvas-dif" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                                <span id="placeholder-dif" class="text-[8px] text-gray-400 pointer-events-none absolute print:hidden">Firma DIF Municipal</span>
                            </div>
                            <button type="button" onclick="limpiarCanvas('canvas-dif', 'placeholder-dif')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar</button>
                            <input type="text" placeholder="DIF Municipal..." class="w-4/5 mx-auto border-b border-gray-400 py-0.5 bg-transparent text-center focus:outline-none focus:border-amber-600 text-[9px]">
                            <p class="text-[8px] text-gray-700 leading-none">
                                Validación del Sistema DIF Municipal<br>
                                <span class="font-semibold">Nombre, firma y sello (20)</span>
                            </p>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </div>

</div>

<!-- CSS Estricto para Forzar Impresión en una Sola Hoja con Fondo -->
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
            max-height: 275mm !important;
            overflow: hidden !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        @page {
            size: letter portrait;
            margin: 5mm;
        }
    }
</style>

<!-- Script de Autocompletado y Dibujo Digital en Canvas -->
<script>
    document.getElementById('selectEscuela').addEventListener('change', function() {
        let option = this.options[this.selectedIndex];
        if(this.value) {
            document.getElementById('inputNombreEscuela').value = option.text.split(' (CCT:')[0];
            document.getElementById('inputCct').value = option.getAttribute('data-cct');
            document.getElementById('inputLocalidad').value = option.getAttribute('data-localidad');
            document.getElementById('inputMunicipio').value = option.getAttribute('data-municipio');
            document.getElementById('inputBeneficiarios').value = option.getAttribute('data-beneficiarios');
        } else {
            document.getElementById('inputNombreEscuela').value = '';
            document.getElementById('inputCct').value = '';
            document.getElementById('inputLocalidad').value = '';
            document.getElementById('inputBeneficiarios').value = '';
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
        const ids = ['canvas-pres', 'canvas-tes', 'canvas-nut', 'canvas-cal', 'canvas-vig', 'canvas-hue', 'canvas-dir', 'canvas-dif'];
        ids.forEach(id => {
            inicializarCanvas(id, 'placeholder-' + id.replace('canvas-', ''));
        });
    });
</script>
@endsection