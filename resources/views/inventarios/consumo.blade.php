@extends('layouts.app')

@section('content')
<style>
    .consumo-wrapper { font-family: 'Poppins', sans-serif; color: #111; }
    .toolbar-consumo { background: #fff; border-radius: 12px; padding: 16px; box-shadow: 0 2px 9px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
    .hoja { width: 210mm; min-height: 297mm; margin: 0 auto 20px; background: #fff; padding: 10mm; box-shadow: 0 2px 14px rgba(0,0,0,0.1); border-radius: 8px; display: flex; flex-direction: column; justify-content: space-between; }
    .encabezado-documento { display: grid; grid-template-columns: 1fr auto; align-items: center; border-bottom: 2px solid #1b4d3e; padding-bottom: 8px; margin-bottom: 8px; }
    .logos-sistema { display: flex; gap: 10px; align-items: center; }
    .logo-slot-s { width: 45px; height: 35px; border: 1px dashed #999; display: flex; align-items: center; justify-content: center; font-size: 6px; text-align: center; color: #666; background: #fafafa; overflow: hidden; }
    .logo-slot-s img { width: 100%; height: 100%; object-fit: contain; }
    .datos-institucion { text-align: right; }
    .datos-institucion strong { font-size: 9pt; display: block; color: #1b4d3e; }
    .datos-institucion span { font-size: 7.5pt; color: #555; }
    .hoja h2 { text-align: center; font-size: 10pt; font-weight: bold; margin: 6px 0; grid-column: span 2; color: #111; }
    .modalidad-box { display: flex; justify-content: space-between; align-items: center; background: #f9fafb; padding: 6px 10px; border: 1px solid #e5e7eb; border-radius: 6px; font-size: 8pt; margin-bottom: 8px; }
    .datos-escuela-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; margin-bottom: 8px; font-size: 7.5pt; }
    .datos-escuela-grid .campo { display: flex; flex-direction: column; }
    .datos-escuela-grid label { font-weight: bold; color: #4b5563; font-size: 7pt; }
    .datos-escuela-grid input { border: 0; border-bottom: 1px dashed #9ca3af; background: #f5fbff; padding: 2px 4px; font: inherit; font-size: 7.5pt; outline: none; font-weight: 600; color: #1f2937; }
    
    .tabla-consumo { width: 100%; border-collapse: collapse; table-layout: fixed; font-size: 6.5pt; margin-bottom: 10px; }
    .tabla-consumo th, .tabla-consumo td { border: 1px solid #333; padding: 1.5px 1px; text-align: center; vertical-align: middle; overflow-wrap: anywhere; }
    .tabla-consumo th { background: #1b4d3e; color: #fff; font-size: 6pt; height: 7mm; }
    
    .col-numero { width: 5%; }
    .col-grado { width: 6%; }
    .col-grupo { width: 6%; }
    .col-nombre { width: 32%; text-align: right; padding-right: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 500; }
    .col-acciones-fila { width: 7%; }

    .fila-alumno:hover { background-color: #f0fdf4; }
    .btn-row-action { opacity: 0; transition: opacity 0.2s ease; font-size: 9px; padding: 2px 5px; border-radius: 4px; cursor: pointer; border: none; margin: 0 1px; }
    .fila-alumno:hover .btn-row-action { opacity: 1; }
    .btn-edit { background: #3b82f6; color: white; }
    .btn-delete { background: #ef4444; color: white; }

    .punto-consumo { width: 100%; height: 18px; border: 0; background: transparent; cursor: pointer; font-weight: bold; font-size: 11pt; color: #1b4d3e; display: flex; align-items: center; justify-content: center; }
    .punto-consumo:hover:not(:disabled) { background: #e6f4ea; }
    .punto-consumo.bloqueado { background: #f3f4f6; cursor: not-allowed; }
    .dia-activo { background: #1b4d3e !important; }
    .dia-inactivo { background: #9ca3af !important; }
    
    .firmas-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 10px; }
    .bloque-firma { text-align: center; font-size: 7.5pt; display: flex; flex-direction: column; align-items: stretch; border: 1px solid #e5e7eb; padding: 8px; border-radius: 8px; background: #fdfdfd; }
    .bloque-firma strong { font-size: 8pt; color: #1b4d3e; margin-bottom: 4px; }
    .bloque-firma input { border: 0; border-bottom: 1px dashed #9ca3af; background: #f5fbff; text-align: center; font: inherit; padding: 2px; margin-bottom: 4px; outline: none; }
    .canvas-firma { height: 45px; width: 100%; border-bottom: 1px solid #333; background: #fff; cursor: crosshair; touch-action: none; margin-bottom: 4px; }
    .limpiar-firma { background: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px; font-size: 6pt; padding: 2px 6px; cursor: pointer; width: max-content; margin: 0 auto; }
    .limpiar-firma:hover { background: #e5e7eb; }
    .pie-documento { display: flex; justify-content: space-between; font-size: 7pt; color: #6b7280; border-top: 1px solid #e5e7eb; padding-top: 4px; margin-top: auto; }
    .acciones-flotantes { position: fixed; bottom: 20px; right: 20px; display: flex; gap: 10px; z-index: 50; }
    .btn-accion { background: #1b4d3e; color: #fff; padding: 10px 16px; border-radius: 12px; font-size: 11px; font-weight: bold; border: 0; cursor: pointer; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transition: background 0.2s; }
    .btn-accion:hover { background: #14382d; }
    .btn-secundario { background: #4b5563; }
    .btn-secundario:hover { background: #374151; }

    @media print {
        body { background: #fff !important; }
        header, nav, .toolbar-consumo, .acciones-flotantes, footer, .btn-row-action, .col-acciones-fila { display: none !important; }
        .hoja { box-shadow: none !important; margin: 0 !important; width: 100% !important; padding: 5mm !important; height: 297mm !important; page-break-after: always; }
        .punto-consumo.bloqueado { background: transparent !important; }
        .limpiar-firma { display: none !important; }
    }
</style>

<div class="consumo-wrapper max-w-7xl mx-auto py-6 space-y-6">
    <div class="toolbar-consumo">
        <div>
            <span class="bg-emerald-50 text-difDark border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded">Módulo Operativo de Consumo</span>
            <h2 class="text-lg font-extrabold text-gray-900 mt-1">Registro Diario de Entrega y Consumo</h2>
            <p class="text-xs text-gray-500">Selecciona un plantel para cambiar CCT, beneficiarios y listado de alumnos.</p>
        </div>
        
        <!-- SELECTOR DINÁMICO DE ESCUELAS -->
        <div class="w-full md:w-72">
            <label class="block text-[10px] font-bold text-gray-700 mb-1">Seleccionar Escuela / Plantel</label>
            <select id="selectEscuela" onchange="cambiarEscuela(this.value)" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-xl bg-gray-50 font-bold text-difDark focus:outline-none focus:border-difPrimary">
                @foreach($listaEscuelas as $esc)
                    <option value="{{ $esc->cct }}" {{ $escuela && $escuela->cct == $esc->cct ? 'selected' : '' }}>
                        {{ $esc->nom_escuela }} ({{ $esc->cct }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-end gap-3 w-full md:w-auto flex-wrap">
            <div class="flex-1 md:w-36">
                <label class="block text-[10px] font-bold text-gray-700 mb-1">Total Beneficiarios</label>
                <input type="number" id="totalAlumnos" min="1" max="400" value="{{ count($alumnosDb) }}" readonly class="w-full px-3 py-2 text-xs border border-gray-200 rounded-xl bg-gray-50 outline-none font-bold text-difDark">
            </div>
            <div class="flex-1 md:w-32">
                <label class="block text-[10px] font-bold text-gray-700 mb-1">Días Hábiles</label>
                <input type="number" id="totalDias" min="1" max="22" value="18" class="w-full px-3 py-2 text-xs border border-gray-200 rounded-xl outline-none focus:border-difPrimary">
            </div>
            <button type="button" id="generar" class="bg-difDark hover:bg-emerald-900 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow h-[34px]">
                Actualizar Vista
            </button>
            <button type="button" id="btnAbrirModal" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow h-[34px]">
                + Agregar Alumno
            </button>
            <button type="button" id="btnRellenarAuto" class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-4 py-2 rounded-xl text-xs transition shadow h-[34px]">
                Rellenar Automático
            </button>
        </div>
    </div>

    <div id="contenedorFormatos"></div>
</div>

<!-- MODAL FLOTANTE PARA AGREGAR / EDITAR ALUMNO -->
<div id="modalAlumno" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl transform transition-all">
        <div class="flex justify-between items-center mb-4 border-b pb-2">
            <h3 id="modalTitulo" class="text-sm font-extrabold text-gray-900">Registrar Nuevo Alumno</h3>
            <button type="button" id="btnCerrarModal" class="text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
        </div>
        
        <form id="formAlumno" class="space-y-4">
            <input type="hidden" id="alumnoIndex" value="-1">
            <input type="hidden" id="alumnoId" value="">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">Grado (Ej. 1, 2, 3)</label>
                    <input type="text" id="inputGrado" required placeholder="Ej. 2" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-lg outline-none focus:border-difDark">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">Grupo</label>
                    <input type="text" id="inputGrupo" required placeholder="Ej. A" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-lg outline-none focus:border-difDark">
                </div>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-700 mb-1">Nombre(s)</label>
                <input type="text" id="inputNombres" required placeholder="Ej. Juan" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-lg outline-none focus:border-difDark">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">Apellido Paterno</label>
                    <input type="text" id="inputApePart" required placeholder="Ej. Pérez" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-lg outline-none focus:border-difDark">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-700 mb-1">Apellido Materno</label>
                    <input type="text" id="inputApeMat" placeholder="Ej. Gómez" class="w-full px-3 py-2 text-xs border border-gray-300 rounded-lg outline-none focus:border-difDark">
                </div>
            </div>
            
            <div class="flex justify-end gap-2 pt-3 border-t">
                <button type="button" id="btnCancelarModal" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-300 transition">Cancelar</button>
                <button type="submit" class="px-4 py-2 bg-difDark text-white rounded-xl text-xs font-semibold hover:bg-emerald-900 transition">Guardar Alumno</button>
            </div>
        </form>
    </div>
</div>

<div class="acciones-flotantes">
    <button type="button" id="limpiarPuntos" class="btn-accion btn-secundario">
        Limpiar Puntos
    </button>
    <button type="button" id="imprimir" class="btn-accion">
        🖨️ Imprimir Formatos
    </button>
</div>

<template id="plantillaHoja">
    <article class="hoja">
        <header class="encabezado-documento">
            <div class="logos-sistema">
                <div class="logo-slot-s"><img src="{{ asset('img/estado.png') }}" alt="Logo 1" onerror="this.style.display='none'"></div>
                <div class="logo-slot-s"><img src="{{ asset('img/difestado.png') }}" alt="Logo 2" onerror="this.style.display='none'"></div>
                <div class="logo-slot-s"><img src="{{ asset('img/meex.png') }}" alt="Logo 3" onerror="this.style.display='none'"></div>
            </div>
            <div class="datos-institucion">
                <strong>SISTEMA PARA EL DESARROLLO INTEGRAL DE LA FAMILIA</strong>
                <span>DEL ESTADO DE MÉXICO</span>
            </div>
            <h2>REGISTRO DIARIO DE ENTREGA Y CONSUMO</h2>
        </header>

        <div class="modalidad-box">
            <div class="flex items-center gap-2">
                <strong>Modalidad del Programa:</strong>
                <label class="flex items-center gap-1 font-normal"><input type="checkbox" checked disabled> Desayuno Frío</label>
            </div>
            <strong class="text-difDark">Folio: {{ $escuela->id_escuela ?? $escuela->id ?? 1 }}</strong>
        </div>

        <section class="datos-escuela-grid">
            <div class="campo"><label>Municipio:</label><input type="text" value="{{ $escuela->municipio ?? 'ALMOLOYA DE JUÁREZ' }}"></div>
            <div class="campo"><label>Localidad:</label><input type="text" value="{{ $escuela->nombre_localidad ?? 'Cabecera Municipal' }}"></div>
            <div class="campo"><label>Nombre de la escuela:</label><input type="text" value="{{ $escuela->nom_escuela ?? '' }}"></div>
            <div class="campo"><label>Clave C.C.T.:</label><input type="text" value="{{ $escuela->cct ?? '' }}"></div>
            <div class="campo"><label>Dotación:</label><input type="text" value="NOVENA ENTREGA 2026"></div>
            <div class="campo"><label>Matrícula:</label><input type="number" class="campo-matricula-dinamica" value="{{ count($alumnosDb) }}"></div>
        </section>

        <section class="tabla-contenedor">
            <table class="tabla-consumo">
                <thead>
                    <tr class="encabezado-columnas">
                        <th rowspan="2" class="col-numero">NO. PROG.</th>
                        <th rowspan="2" class="col-grado">Grado</th>
                        <th rowspan="2" class="col-grupo">Grupo</th>
                        <th rowspan="2" class="col-nombre">Nombre del alumno</th>
                        <th rowspan="2" class="col-acciones-fila">Acciones</th>
                        <th colspan="22">DÍAS HÁBILES DE CONSUMO</th>
                    </tr>
                    <tr class="fila-dias"></tr>
                </thead>
                <tbody class="cuerpo-alumnos"></tbody>
            </table>
        </section>

        <section class="firmas-grid">
            <div class="bloque-firma">
                <strong>Integrante del Comité</strong>
                <input type="text" placeholder="Nombre del integrante">
                <input type="text" placeholder="Cargo">
                <canvas class="canvas-firma"></canvas>
                <button type="button" class="limpiar-firma">Limpiar firma</button>
                <small class="text-gray-400 mt-1">Nombre / Cargo / Firma</small>
            </div>
            <div class="bloque-firma">
                <strong>Plantel Escolar</strong>
                <input type="text" placeholder="Nombre del responsable">
                <input type="text" placeholder="Cargo">
                <canvas class="canvas-firma"></canvas>
                <button type="button" class="limpiar-firma">Limpiar firma</button>
                <small class="text-gray-400 mt-1">Nombre / Cargo / Firma / Sello</small>
            </div>
        </section>

        <footer class="pie-documento">
            <span>REGISTRO DIARIO DE ENTREGA Y CONSUMO - SIADE 2026</span>
            <span class="numero-hoja"></span>
        </footer>
    </article>
</template>

<script>
const MAX_ALUMNOS_HOJA = 55;
const MAX_DIAS = 22;

let alumnos = @json($alumnosDb);
const idEscuela = "{{ $escuela->id_escuela ?? $escuela->id ?? 1 }}";

const contenedor = document.getElementById("contenedorFormatos");
const plantilla = document.getElementById("plantillaHoja");
const modalAlumno = document.getElementById("modalAlumno");
const formAlumno = document.getElementById("formAlumno");

// Función para cambiar de escuela desde el select superior
function cambiarEscuela(cct) {
    if (cct) {
        window.location.href = `/inventarios/registro-consumo/${cct}`;
    }
}

function crearCeldaConsumo(dia, alumnoNum, diasHabiles, alumnoActivo) {
    const celda = document.createElement("td");
    const boton = document.createElement("button");
    boton.type = "button";
    boton.className = "punto-consumo";
    boton.setAttribute("aria-label", "Alumno " + alumnoNum + ", día " + dia);

    if (!alumnoActivo || dia > diasHabiles) {
        boton.disabled = true;
        boton.classList.add("bloqueado");
    } else {
        boton.addEventListener("click", () => {
            boton.classList.toggle("marcado");
            boton.textContent = boton.classList.contains("marcado") ? "•" : "";
        });
    }
    celda.appendChild(boton);
    return celda;
}

function crearHoja(numeroHoja, alumnosDeHoja, diasHabiles) {
    const fragmento = plantilla.content.cloneNode(true);
    const hoja = fragmento.querySelector(".hoja");
    hoja.querySelector(".numero-hoja").textContent = "Hoja " + numeroHoja;

    const inputMatriculaHoja = hoja.querySelector(".campo-matricula-dinamica");
    if(inputMatriculaHoja) {
        inputMatriculaHoja.value = alumnos.length;
    }

    const filaDias = hoja.querySelector(".fila-dias");
    for (let dia = 1; dia <= MAX_DIAS; dia++) {
        const th = document.createElement("th");
        th.textContent = dia;
        th.className = dia <= diasHabiles ? "dia-activo" : "dia-inactivo";
        filaDias.appendChild(th);
    }

    const cuerpo = hoja.querySelector(".cuerpo-alumnos");
    for (let i = 0; i < MAX_ALUMNOS_HOJA; i++) {
        const alumnoGlobal = alumnosDeHoja.inicio + i;
        const alumno = alumnos[alumnoGlobal];
        const alumnoActivo = i < alumnosDeHoja.cantidad;
        const fila = document.createElement("tr");
        fila.className = "fila-alumno";

        const numero = document.createElement("td");
        numero.textContent = alumnoGlobal + 1;
        fila.appendChild(numero);

        const grado = document.createElement("td");
        grado.textContent = alumno ? alumno.grado : "";
        fila.appendChild(grado);

        const grupo = document.createElement("td");
        grupo.textContent = alumno ? alumno.grupo : "";
        fila.appendChild(grupo);

        const nombre = document.createElement("td");
        nombre.className = "col-nombre";
        if (alumno) {
            // Sincronizado estrictamente con ape_part como pediste
            const nombreCompleto = [alumno.nombres, alumno.ape_part, alumno.ape_mat]
                .filter(Boolean)
                .join(" ")
                .trim();
            nombre.textContent = nombreCompleto || alumno.nombre || "";
        }
        fila.appendChild(nombre);

        const tdAcciones = document.createElement("td");
        tdAcciones.className = "col-acciones-fila";
        if (alumno) {
            const btnEdit = document.createElement("button");
            btnEdit.type = "button";
            btnEdit.className = "btn-row-action btn-edit";
            btnEdit.textContent = "✎";
            btnEdit.title = "Editar alumno";
            btnEdit.addEventListener("click", () => abrirModalEditar(alumnoGlobal));

            const btnDel = document.createElement("button");
            btnDel.type = "button";
            btnDel.className = "btn-row-action btn-delete";
            btnDel.textContent = "✕";
            btnDel.title = "Eliminar alumno";
            btnDel.addEventListener("click", () => eliminarAlumno(alumnoGlobal));

            tdAcciones.appendChild(btnEdit);
            tdAcciones.appendChild(btnDel);
        }
        fila.appendChild(tdAcciones);

        for (let dia = 1; dia <= MAX_DIAS; dia++) {
            fila.appendChild(crearCeldaConsumo(dia, alumnoGlobal + 1, diasHabiles, alumnoActivo));
        }
        cuerpo.appendChild(fila);
    }

    configurarFirmas(hoja);
    return fragmento;
}

function configurarFirmas(hoja) {
    hoja.querySelectorAll(".bloque-firma").forEach(bloque => {
        const canvas = bloque.querySelector("canvas");
        const botonLimpiar = bloque.querySelector(".limpiar-firma");
        const contexto = canvas.getContext("2d");

        function ajustarCanvas() {
            const rect = canvas.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                canvas.width = rect.width;
                canvas.height = rect.height;
                contexto.lineWidth = 2.5;
                contexto.lineCap = "round";
                contexto.lineJoin = "round";
                contexto.strokeStyle = "#1b4d3e";
            }
        }

        setTimeout(ajustarCanvas, 50);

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

        canvas.addEventListener("pointerdown", e => {
            dibujando = true;
            canvas.setPointerCapture(e.pointerId);
            const p = obtenerPosicion(e);
            contexto.beginPath();
            contexto.moveTo(p.x, p.y);
            e.preventDefault();
        });

        canvas.addEventListener("pointermove", e => {
            if (!dibujando) return;
            const p = obtenerPosicion(e);
            contexto.lineTo(p.x, p.y);
            contexto.stroke();
            e.preventDefault();
        });

        const finalizarTrazo = e => {
            if (dibujando) {
                dibujando = false;
                try {
                    canvas.releasePointerCapture(e.pointerId);
                } catch (err) {}
            }
        };

        canvas.addEventListener("pointerup", finalizarTrazo);
        canvas.addEventListener("pointercancel", finalizarTrazo);

        botonLimpiar.addEventListener("click", () => {
            contexto.clearRect(0, 0, canvas.width, canvas.height);
        });
    });
}

function generarFormatos() {
    const inputBeneficiarios = document.getElementById("totalAlumnos");
    if (inputBeneficiarios) {
        inputBeneficiarios.value = alumnos.length;
    }

    const dias = Math.max(1, Math.min(22, Number(document.getElementById("totalDias").value) || 1));
    contenedor.innerHTML = "";

    const baseContador = alumnos.length;
    const totalHojasAlumnos = baseContador > 0 ? baseContador : 1;
    const cantidadHojas = Math.ceil(totalHojasAlumnos / MAX_ALUMNOS_HOJA);

    for (let hoja = 0; hoja < cantidadHojas; hoja++) {
        const inicio = hoja * MAX_ALUMNOS_HOJA;
        const cantidad = baseContador > 0 ? Math.min(MAX_ALUMNOS_HOJA, baseContador - inicio) : 0;
        const fragmento = crearHoja(hoja + 1, {inicio, cantidad}, dias);
        contenedor.appendChild(fragmento);
    }
}

// CONTROL DE MODAL
document.getElementById("btnAbrirModal").addEventListener("click", () => {
    document.getElementById("modalTitulo").textContent = "Registrar Nuevo Alumno";
    document.getElementById("alumnoIndex").value = "-1";
    document.getElementById("alumnoId").value = "";
    formAlumno.reset();
    modalAlumno.classList.remove("hidden");
});

function cerrarModal() {
    modalAlumno.classList.add("hidden");
}

document.getElementById("btnCerrarModal").addEventListener("click", cerrarModal);
document.getElementById("btnCancelarModal").addEventListener("click", cerrarModal);

function abrirModalEditar(index) {
    const alu = alumnos[index];
    document.getElementById("modalTitulo").textContent = "Editar Alumno";
    document.getElementById("alumnoIndex").value = index;
    document.getElementById("alumnoId").value = alu.id_alumno || "";
    
    document.getElementById("inputGrado").value = alu.grado || "";
    document.getElementById("inputGrupo").value = alu.grupo || "";
    document.getElementById("inputNombres").value = alu.nombres || "";
    document.getElementById("inputApePart").value = alu.ape_part || "";
    document.getElementById("inputApeMat").value = alu.ape_mat || "";

    modalAlumno.classList.remove("hidden");
}

// ENVÍO DE DATOS AL SERVIDOR CON FETCH (GUARDAR / EDITAR)
formAlumno.addEventListener("submit", (e) => {
    e.preventDefault();
    const index = parseInt(document.getElementById("alumnoIndex").value);
    
    const datosEnvio = {
        id_alumno: document.getElementById("alumnoId").value,
        id_escuela: idEscuela,
        grado: document.getElementById("inputGrado").value,
        grupo: document.getElementById("inputGrupo").value,
        nombres: document.getElementById("inputNombres").value,
        ape_part: document.getElementById("inputApePart").value,
        ape_mat: document.getElementById("inputApeMat").value,
        _token: "{{ csrf_token() }}"
    };

    fetch("{{ route('alumnos.guardar') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "Accept": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify(datosEnvio)
    })
    .then(async response => {
        const text = await response.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error("Respuesta cruda del servidor:", text);
            throw new Error("El servidor devolvió un error. Revisa la consola F12.");
        }

        if (!response.ok || !data.success) {
            let mensajeError = data.error || "Error al procesar en el servidor";
            if (data.errors) {
                mensajeError = Object.values(data.errors).flat().join(", ");
            }
            throw new Error(mensajeError);
        }
        return data;
    })
    .then(data => {
        const nombreCompleto = [datosEnvio.nombres, datosEnvio.ape_part, datosEnvio.ape_mat]
            .filter(Boolean)
            .join(" ")
            .trim()
            .toUpperCase();
        
        const registroActualizado = {
            id_alumno: index === -1 ? data.id_alumno : alumnos[index].id_alumno,
            grado: datosEnvio.grado,
            grupo: datosEnvio.grupo,
            nombres: datosEnvio.nombres,
            ape_part: datosEnvio.ape_part,
            ape_mat: datosEnvio.ape_mat,
            nombre: nombreCompleto
        };

        if (index === -1) {
            alumnos.push(registroActualizado);
        } else {
            alumnos[index] = registroActualizado;
        }

        cerrarModal();
        generarFormatos();
    })
    .catch(error => {
        console.error("Error detallado:", error);
        alert("No se pudo guardar: " + error.message);
    });
});

// ELIMINAR ALUMNO CON ALERTA Y PETICIÓN DELETE
function eliminarAlumno(index) {
    const alu = alumnos[index];
    const nombreCompleto = [alu.nombres, alu.ape_part, alu.ape_mat].filter(Boolean).join(" ");
    if (confirm("¿Estás seguro de eliminar a " + nombreCompleto + " de la base de datos?")) {
        if (alu.id_alumno) {
            fetch("/inventarios/alumnos/eliminar/" + alu.id_alumno, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                }
            })
            .then(async response => {
                const text = await response.text();
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    console.error("Respuesta cruda eliminar:", text);
                    throw new Error("Error del servidor al eliminar.");
                }

                if (!response.ok || !data.success) {
                    throw new Error(data.error || "No se pudo eliminar");
                }
                alumnos.splice(index, 1);
                generarFormatos();
            })
            .catch(error => {
                alert("Error al eliminar: " + error.message);
            });
        } else {
            alumnos.splice(index, 1);
            generarFormatos();
        }
    }
}

document.getElementById("btnRellenarAuto").addEventListener("click", () => {
    document.querySelectorAll(".punto-consumo").forEach(punto => {
        if (!punto.disabled) {
            punto.classList.add("marcado");
            punto.textContent = "•";
        }
    });
});

document.getElementById("limpiarPuntos").addEventListener("click", () => {
    document.querySelectorAll(".punto-consumo").forEach(punto => {
        punto.classList.remove("marcado");
        punto.textContent = "";
    });
});

document.getElementById("imprimir").addEventListener("click", () => {
    window.print();
});

document.getElementById("generar").addEventListener("click", generarFormatos);
generarFormatos();
</script>
@endsection