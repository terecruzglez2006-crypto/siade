@extends('layouts.app')

@section('content')
<style>
    .page-recibo { max-width: 210mm; margin: 0 auto; background: #fff; padding: 6mm 8mm; border-radius: 12px; box-shadow: 0 2px 14px rgba(0,0,0,0.05); }
    .meta-recibo { width: 100%; border-collapse: collapse; font-size: 8pt; }
    .meta-recibo td { border: 1px solid #333; padding: 1.2mm 1.5mm; height: 6.5mm; }
    .meta-recibo td:first-child { font-weight: bold; width: 36%; white-space: nowrap; background: #f9fafb; }
    .editable-recibo { width: 100%; border: 0; border-bottom: 1px dashed #6993aa; background: #f5fbff; padding: 1px 3px; font: inherit; color: #111; outline: none; }
    .editable-recibo:focus { background: #fff; border-bottom: 2px solid #1b4d3e; }
    .readonly-recibo { width: 100%; border: 0; border-bottom: 1px dashed #9ca3af; background: #f9fafb; padding: 1px 3px; font: inherit; color: #374151; outline: none; font-weight: bold; cursor: not-allowed; }
    
    .data-recibo { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 6.8pt; }
    .data-recibo th, .data-recibo td { border: 1px solid #333; padding: 1mm 0.6mm; text-align: center; vertical-align: middle; overflow-wrap: anywhere; }
    .data-recibo th { background: #1b4d3e; color: #fff; font-size: 6.4pt; height: 9mm; }
    .data-recibo td.product { text-align: left; padding-left: 1.4mm; }
    .data-recibo td.day { font-weight: bold; background: #fdfbf7; }
    .data-recibo input { width: 100%; text-align: center; border: 0; border-bottom: 1px dashed #6993aa; background: #f5fbff; font: inherit; padding: 1px; outline: none; }
    .data-recibo input:focus { background: #fff; border-bottom: 2px solid #1b4d3e; }
    .input-total { background: #e6f4ea !important; font-weight: bold; color: #1b4d3e !important; }

    .signatures-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 3.5mm; margin-top: 8mm; align-items: start; }
    .sig-box { min-width: 0; text-align: center; font-size: 7pt; display: flex; flex-direction: column; align-items: stretch; }
    .sig-box h3 { font-size: 7.3pt; line-height: 1.25; min-height: 8mm; margin: 0 0 2mm; text-transform: uppercase; color: #1b4d3e; font-weight: bold; }
    .sig-person { width: 100%; border: 0; border-bottom: 1px dashed #6993aa; background: #f5fbff; text-align: center; font: inherit; padding: 1.2mm 0.5mm; margin: 0 0 1mm; outline: none; }
    .sig-person:focus { background: #fff; border-bottom: 2px solid #1b4d3e; }
    .canvaswrap { height: 16mm; position: relative; border-bottom: 1px solid #111; margin: 0 0 1.5mm; touch-action: none; background: #fff; }
    .canvaswrap canvas { width: 100%; height: 100%; display: block; touch-action: none; cursor: crosshair; }
    @media print {
        body { background: #fff !important; }
        header, nav, .toolbar-recibo, .sig-box button, footer { display: none !important; }
        .page-recibo { box-shadow: none !important; padding: 0 !important; width: 100% !important; }
        .editable-recibo, .data-recibo input, .sig-person { background: transparent !important; border: 0 !important; color: #000 !important; }
    }
</style>

<div class="space-y-6 max-w-7xl mx-auto py-6">
    
    <div class="toolbar-recibo bg-white p-4 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-gray-800">Recibo de Entrega de Insumos Alimenticios - Desayunos Fríos</h2>
            <p class="text-xs text-gray-500">Selecciona la escuela para bloquear/autocompletar sus datos y edita los valores y cantidades de la tabla.</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="clearSignatures()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs px-4 py-2.5 rounded-xl font-semibold transition">Limpiar Firmas</button>
            <button onclick="window.print()" class="bg-difDark hover:bg-emerald-900 text-white text-xs px-4 py-2.5 rounded-xl font-semibold transition shadow flex items-center gap-2">
                🖨️ Imprimir Recibo
            </button>
        </div>
    </div>

    <main class="page-recibo">
        <div class="grid grid-cols-3 gap-3 mb-2 items-center justify-items-center">
            <div class="h-12 flex items-center justify-center overflow-hidden"><img src="{{ asset('img/estado.png') }}" alt="Logotipo 1" class="h-full object-contain" onerror="this.style.display='none'"></div>
            <div class="h-12 flex items-center justify-center overflow-hidden"><img src="{{ asset('img/meex.png') }}" alt="Logotipo 2" class="h-full object-contain" onerror="this.style.display='none'"></div>
            <div class="h-12 flex items-center justify-center overflow-hidden"><img src="{{ asset('img/200yaersal.png') }}" alt="Logotipo 3" class="h-full object-contain" onerror="this.style.display='none'"></div>
        </div>

        <div class="text-center font-bold text-[10pt] border-t-2 border-gray-900 pt-2 pb-2 mb-2">
            RECIBO DE ENTREGA DE INSUMOS ALIMENTICIOS DE LOS DESAYUNOS ESCOLARES FRÍOS A ESCUELAS
        </div>

        <div class="grid grid-cols-2 gap-4 mb-3">
            <table class="meta-recibo">
                <tr><td>Municipio:</td><td><input class="readonly-recibo" id="valMunicipio" value="{{ $escuela->municipio ?? 'ALMOLOYA DE JUÁREZ' }}" readonly></td></tr>
                <tr><td>DOTACIÓN:</td><td><input class="editable-recibo" value="NOVENA ENTREGA 2026"></td></tr>
                <tr>
                    <td>ESCUELA:</td>
                    <td>
                        <select id="selectEscuela" class="editable-recibo font-bold cursor-pointer" onchange="cambiarEscuela(this)">
                            @foreach($listaEscuelas ?? [] as $esc)
                                <option value="{{ $esc->cct }}" 
                                    data-nombre="{{ $esc->nom_escuela }}" 
                                    data-municipio="{{ $esc->municipio ?? 'ALMOLOYA DE JUÁREZ' }}"
                                    data-localidad="{{ $esc->nombre_localidad ?? 'SIN LOCALIDAD' }}" 
                                    data-turno="{{ $esc->turno ?? 'Matutino' }}" 
                                    data-beneficiarios="{{ $esc->beneficiarios ?? 0 }}"
                                    data-id="{{ $esc->id_escuela ?? $esc->id ?? 1 }}"
                                    {{ (isset($escuela) && $escuela->cct == $esc->cct) ? 'selected' : '' }}>
                                    {{ $esc->nom_escuela }}
                                </option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr><td>C.C.T.</td><td><input class="readonly-recibo font-bold" id="valCct" value="{{ $escuela->cct ?? '' }}" readonly></td></tr>
                <tr><td>TURNO</td><td><input class="readonly-recibo" id="valTurno" value="{{ $escuela->turno ?? 'Matutino' }}" readonly></td></tr>
            </table>
            <table class="meta-recibo">
                <tr><td>FECHA DE ENTREGA</td><td><input class="editable-recibo" placeholder="Escribir fecha"></td></tr>
                <tr><td>DÍAS HÁBILES</td><td><input class="editable-recibo" id="valDiasHabiles" value="18"></td></tr>
                <tr><td>LOCALIDAD</td><td><input class="readonly-recibo" id="valLocalidad" value="{{ $escuela->nombre_localidad ?? 'SIN LOCALIDAD' }}" readonly></td></tr>
                <tr><td>No. DE BENEFICIARIOS</td><td><input class="readonly-recibo font-bold" id="valBeneficiarios" value="{{ $escuela->beneficiarios ?? 0 }}" readonly></td></tr>
                <tr><td>PRODUCTO A ENTREGAR</td><td><input class="editable-recibo" value="136"></td></tr>
            </table>
        </div>

        <div class="flex justify-between items-center text-xs font-bold my-2 px-1">
            <span class="text-difDark">DESAYUNO GRATUITO</span>
            <span>DESCRIPCIÓN DEL PRODUCTO</span>
            <span class="text-gray-500" id="lblFolio">Folio: 9a. Entrega-{{ $escuela->id_escuela ?? $escuela->id ?? 1 }}</span>
        </div>

        <table class="data-recibo mb-6">
            <colgroup>
                <col style="width:10%"><col style="width:23%"><col style="width:10%"><col style="width:11%"><col style="width:8%"><col style="width:8%"><col style="width:8%"><col style="width:8%"><col style="width:14%">
            </colgroup>
            <thead>
                <tr>
                    <th>MENÚ</th><th>PRODUCTO</th><th>No. LOTE</th><th>FECHA DE CADUCIDAD</th><th>No. DE DÍAS</th><th>PIEZAS X CAJA</th><th>No. CAJAS</th><th>No. PIEZAS</th><th>CANTIDAD TOTAL DE PIEZAS</th>
                </tr>
            </thead>
            <tbody>
                <tr class="fila-producto">
                    <td class="day" rowspan="2">LUNES</td>
                    <td class="product">Barra Crunch Sabor Dulce de Leche y Vainilla</td>
                    <td><input value="28896"></td><td><input value="25.05.27"></td>
                    <td><input type="number" class="val-dias" value="3" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="280" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="24" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="24" readonly></td>
                </tr>
                <tr class="fila-producto">
                    <td class="product">Mix de fruta (uva pasa, arándano y cacahuate)</td>
                    <td><input value="30026"></td><td><input value="27.05.27"></td>
                    <td><input type="number" class="val-dias" value="3" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="320" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="24" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="24" readonly></td>
                </tr>
                
                <tr class="fila-producto">
                    <td class="day" rowspan="2">MARTES</td>
                    <td class="product">Mini Galleta Integral Letra Sabor Vainilla</td>
                    <td><input value="B0273"></td><td><input value="02.10.27"></td>
                    <td><input type="number" class="val-dias" value="4" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="260" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="32" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="32" readonly></td>
                </tr>
                <tr class="fila-producto">
                    <td class="product">Mix De Fruta Uva Pasa, Manzana y Cacahuate</td>
                    <td><input value="30126"></td><td><input value="28.05.27"></td>
                    <td><input type="number" class="val-dias" value="4" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="320" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="32" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="32" readonly></td>
                </tr>

                <tr class="fila-producto">
                    <td class="day" rowspan="2">MIÉRCOLES</td>
                    <td class="product">Hojuelas De Avena, Arroz Y Quinoa</td>
                    <td><input value="M09"></td><td><input value="22.03.27"></td>
                    <td><input type="number" class="val-dias" value="4" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="300" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="32" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="32" readonly></td>
                </tr>
                <tr class="fila-producto">
                    <td class="product">Mix De Fruta Arándano, Plátano y Cacahuate</td>
                    <td><input value="30226"></td><td><input value="29.05.27"></td>
                    <td><input type="number" class="val-dias" value="4" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="320" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="32" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="32" readonly></td>
                </tr>

                <tr class="fila-producto">
                    <td class="day" rowspan="2">JUEVES</td>
                    <td class="product">Mini Galleta Integral Osito Sabor Naranja</td>
                    <td><input value="B0274"></td><td><input value="02.10.27"></td>
                    <td><input type="number" class="val-dias" value="4" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="260" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="32" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="32" readonly></td>
                </tr>
                <tr class="fila-producto">
                    <td class="product">Barra De Manzana y Cacahuate con Chile Sabor Tamarindo</td>
                    <td><input value="SPL37F"></td><td><input value="11.09.27"></td>
                    <td><input type="number" class="val-dias" value="4" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="170" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="32" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="32" readonly></td>
                </tr>

                <tr class="fila-producto">
                    <td class="day" rowspan="2">VIERNES</td>
                    <td class="product">Barra De Cereales Con Suero De Leche</td>
                    <td><input value="29926"></td><td><input value="26.05.27"></td>
                    <td><input type="number" class="val-dias" value="2" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="280" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="16" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="16" readonly></td>
                </tr>
                <tr class="fila-producto">
                    <td class="product">Mix de Fruta Uva Pasa, Piña Y Cacahuate</td>
                    <td><input value="30326"></td><td><input value="30.05.27"></td>
                    <td><input type="number" class="val-dias" value="2" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="320" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="0" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="16" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="16" readonly></td>
                </tr>

                <tr class="fila-producto" style="height:9mm;">
                    <td class="day">LUNES-VIERNES</td>
                    <td class="product">Leche Descremada Ultrapasteurizada De 250 Ml.</td>
                    <td><input value="24.MAR.27"></td><td><input value="29.MAR.27"></td>
                    <td><input type="number" class="val-dias" value="18" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-caja" value="27" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-cajas" value="5" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-pzas-sueltas" value="1" oninput="calcularFila(this)"></td>
                    <td><input type="number" class="val-total input-total" value="136" readonly></td>
                </tr>
            </tbody>
        </table>

        <section class="signatures-grid">
            <div class="sig-box">
                <h3>Recibe Plantel Escolar</h3>
                <input class="sig-person" placeholder="Nombre de quien recibe">
                <input class="sig-person" placeholder="Cargo">
                <div class="canvaswrap"><canvas></canvas></div>
                <small class="text-[6.2pt] text-gray-500">Nombre, cargo, firma y sello</small>
                <button type="button" onclick="clearOne(this)" class="no-print mt-1 text-[6pt] bg-gray-100 hover:bg-gray-200 py-0.5 px-2 rounded">Borrar firma</button>
            </div>
            <div class="sig-box">
                <h3>Entrega SMDIF (Chofer)</h3>
                <input class="sig-person" placeholder="Nombre del chofer">
                <input class="sig-person" value="Chofer">
                <div class="canvaswrap"><canvas></canvas></div>
                <small class="text-[6.2pt] text-gray-500">Nombre, cargo y firma</small>
                <button type="button" onclick="clearOne(this)" class="no-print mt-1 text-[6pt] bg-gray-100 hover:bg-gray-200 py-0.5 px-2 rounded">Borrar firma</button>
            </div>
            <div class="sig-box">
                <h3>Responsable del Programa SMDIF</h3>
                <input class="sig-person" value="NIVIA CRYSTAL MIRANDA B.">
                <input class="sig-person" value="Coordinadora DEF">
                <div class="canvaswrap"><canvas></canvas></div>
                <small class="text-[6.2pt] text-gray-500">Nombre, cargo, firma y sello</small>
                <button type="button" onclick="clearOne(this)" class="no-print mt-1 text-[6pt] bg-gray-100 hover:bg-gray-200 py-0.5 px-2 rounded">Borrar firma</button>
            </div>
            <div class="sig-box">
                <h3>Vo.Bo. SMDIF</h3>
                <input class="sig-person" value="ARQ. ADRIANA ÁLVAREZ CONTRERAS">
                <input class="sig-person" value="Directora SMDIF">
                <div class="canvaswrap"><canvas></canvas></div>
                <small class="text-[6.2pt] text-gray-500">Nombre, cargo, firma y sello</small>
                <button type="button" onclick="clearOne(this)" class="no-print mt-1 text-[6pt] bg-gray-100 hover:bg-gray-200 py-0.5 px-2 rounded">Borrar firma</button>
            </div>
        </section>
    </main>
</div>

<script>
function cambiarEscuela(select) {
    const opt = select.options[select.selectedIndex];
    document.getElementById('valMunicipio').value = opt.getAttribute('data-municipio');
    document.getElementById('valCct').value = opt.value;
    document.getElementById('valLocalidad').value = opt.getAttribute('data-localidad');
    document.getElementById('valTurno').value = opt.getAttribute('data-turno');
    document.getElementById('valBeneficiarios').value = opt.getAttribute('data-beneficiarios');
    document.getElementById('lblFolio').textContent = 'Folio: 9a. Entrega-' + opt.getAttribute('data-id');
}

function calcularFila(input) {
    const fila = input.closest('.fila-producto');
    if (!fila) return;
    
    const pzasCaja = parseFloat(fila.querySelector('.val-pzas-caja').value) || 0;
    const cajas = parseFloat(fila.querySelector('.val-cajas').value) || 0;
    const pzasSueltas = parseFloat(fila.querySelector('.val-pzas-sueltas').value) || 0;
    
    const total = (pzasCaja * cajas) + pzasSueltas;
    fila.querySelector('.val-total').value = total;
}

function setupCanvas(canvas){
    const ctx = canvas.getContext('2d');
    let drawing = false, last = null;
    function resize(){
        const r = canvas.getBoundingClientRect();
        const old = document.createElement('canvas');
        old.width = canvas.width; old.height = canvas.height;
        if(old.width && old.height) old.getContext('2d').drawImage(canvas, 0, 0);
        canvas.width = Math.max(1, Math.round(r.width * 2));
        canvas.height = Math.max(1, Math.round(r.height * 2));
        if(old.width && old.height) ctx.drawImage(old, 0, 0, canvas.width, canvas.height);
        ctx.strokeStyle = '#1b4d3e';
        ctx.lineWidth = 2.3;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';
    }
    resize();
    if('ResizeObserver' in window) new ResizeObserver(resize).observe(canvas);
    function point(e){
        const r = canvas.getBoundingClientRect();
        return { x: (e.clientX - r.left) * canvas.width / r.width, y: (e.clientY - r.top) * canvas.height / r.height };
    }
    canvas.addEventListener('pointerdown', e => { drawing = true; last = point(e); canvas.setPointerCapture(e.pointerId); });
    canvas.addEventListener('pointermove', e => { if(!drawing) return; const p = point(e); ctx.beginPath(); ctx.moveTo(last.x, last.y); ctx.lineTo(p.x, p.y); ctx.stroke(); last = p; });
    ['pointerup', 'pointercancel', 'lostpointercapture'].forEach(n => canvas.addEventListener(n, () => { drawing = false; last = null; }));
}
document.querySelectorAll('canvas').forEach(setupCanvas);
function clearOne(btn){
    const c = btn.parentElement.querySelector('canvas');
    c.getContext('2d').clearRect(0, 0, c.width, c.height);
}
function clearSignatures(){
    document.querySelectorAll('canvas').forEach(c => c.getContext('2d').clearRect(0, 0, c.width, c.height));
}
</script>
@endsection