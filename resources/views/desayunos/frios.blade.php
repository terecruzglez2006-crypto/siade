@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto py-6">
    
    <!-- Barra de Encabezado y Control -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center space-x-3 w-full md:w-auto">
            <a href="{{ route('inventario.index') }}" class="p-2.5 bg-gray-50 hover:bg-emerald-50 rounded-xl text-difDark border border-gray-200 transition" title="Volver a Inventarios">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                    <h2 class="text-lg font-bold text-gray-800">Catálogo - Desayunos Fríos</h2>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Control visual interactivo con persistencia en base de datos.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3 w-full md:w-auto justify-end">
            <div class="relative flex-1 md:w-72">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="searchInput" onkeyup="filtrarInsumos()" placeholder="Buscar producto o lote..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
            </div>
            <!-- Botón para Registrar Nuevo Insumo -->
            <button onclick="abrirModalRegistro()" class="bg-difDark hover:bg-emerald-900 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow transition flex items-center gap-2 whitespace-nowrap">
                <i class="fa-solid fa-plus"></i> Registrar Insumo
            </button>
        </div>
    </div>

    <!-- Rejilla de Productos con Efecto 3D Real -->
    <div id="gridInsumos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 pt-4 pb-6">
        @foreach($insumos as $insumo)
        <div class="perspective-container p-2" style="perspective: 1000px;">
            <div class="card-insumo bg-white rounded-3xl shadow-lg hover:shadow-2xl border border-gray-200/90 p-6 transition-all duration-500 transform hover:-translate-y-3 hover:scale-105 hover:rotate-x-2 flex flex-col justify-between h-full relative overflow-hidden group" style="transform-style: preserve-3d;">
                
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-emerald-500 via-difDark to-emerald-700 opacity-90 group-hover:opacity-100"></div>

                <div>
                    <!-- Header Card -->
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                        <span class="font-mono text-xs font-bold bg-sky-50 text-sky-800 border border-sky-200 px-2.5 py-1 rounded-lg shadow-xs">{{ $insumo->clave_producto }}</span>
                        
                        @php
                            $caducidad = \Carbon\Carbon::parse($insumo->fec_caduca);
                            $diasRestantes = now()->diffInDays($caducidad, false);
                            $badgeColor = $diasRestantes < 60 ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200';
                            $iconCaduca = $diasRestantes < 60 ? 'fa-triangle-exclamation text-amber-600' : 'fa-circle-check text-emerald-600';
                        @endphp

                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] font-semibold {{ $badgeColor }} px-2.5 py-1 rounded-full border flex items-center gap-1 shadow-xs">
                                <i class="fa-solid {{ $iconCaduca }}"></i> Caduca: {{ \Carbon\Carbon::parse($insumo->fec_caduca)->format('d/m/Y') }}
                            </span>
                            
                            <!-- Botones de Acción (Editar y Eliminar usando id_lote) -->
                            <div class="flex items-center space-x-1">
                                <button onclick="abrirModalEdicion({{ $insumo->id_lote }}, '{{ $insumo->nombre_producto }}', '{{ $insumo->lote }}', {{ $insumo->cant_disponible }}, '{{ $insumo->fec_caduca }}')" class="text-gray-400 hover:text-difPrimary p-1.5 rounded-lg hover:bg-gray-100 transition shadow-xs" title="Examinar / Editar">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>
                                <form action="{{ route('inventario.destroy', $insumo->id_lote) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este insumo de la base de datos?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition shadow-xs" title="Eliminar">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Imagen Real leída de la BD con respaldo dinámico -->
                    <div class="py-5 flex justify-center items-center bg-gray-50/90 rounded-2xl my-4 border border-gray-100 h-44 relative overflow-hidden group-hover:bg-emerald-50/40 transition-all">
                        @php
                            $imagenProd = (!empty($insumo->imagen)) ? 'img/' . $insumo->imagen : null;
                            if(!$imagenProd) {
                                $imagenProd = 'img/leche_dif.png';
                                if($insumo->clave_producto == 'IF-002') $imagenProd = 'img/fruta_deshidratada.png';
                                if($insumo->clave_producto == 'IF-003') $imagenProd = 'img/barras_cereal.png';
                            }
                        @endphp
                        <img src="{{ asset($imagenProd) }}" alt="{{ $insumo->nombre_producto }}" class="max-h-36 object-contain transform transition-transform duration-700 group-hover:scale-125 group-hover:-translate-y-2 drop-shadow-2xl" onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/2619/2619554.png';">
                    </div>

                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center mb-3">Lote: {{ $insumo->lote }}</p>

                    <div class="space-y-1 mb-5">
                        <h3 class="text-sm font-bold text-gray-800 group-hover:text-difDark transition-colors">{{ $insumo->nombre_producto }}</h3>
                        <p class="text-[11px] text-gray-400 font-medium">Almacén Central • Estado: <span class="text-emerald-600 font-bold">{{ $insumo->estado }}</span></p>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-between items-center text-xs">
                    <span class="text-gray-500 font-medium">Stock Disponible:</span>
                    <span class="font-black text-difDark bg-emerald-50 px-3.5 py-1.5 rounded-xl border border-emerald-100 shadow-inner group-hover:bg-difDark group-hover:text-white transition-colors duration-300">{{ number_format($insumo->cant_disponible, 2) }} {{ $insumo->unidad_medida }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- Modal Flotante de Edición / Examinar -->
<div id="modalEdicion" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 space-y-4">
        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-difPrimary"></i> Examinar y Editar Insumo
            </h3>
            <button onclick="cerrarModalEdicion()" class="text-gray-400 hover:text-gray-600 text-sm font-bold p-1"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <form id="formEdicion" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nombre del Producto</label>
                <input type="text" id="editNombre" name="nombre_producto" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Lote</label>
                    <input type="text" id="editLote" name="lote" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Stock Disponible</label>
                    <input type="number" step="0.01" id="editStock" name="cant_disponible" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Fecha de Caducidad</label>
                    <input type="date" id="editCaduca" name="fec_caduca" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Examinar / Cambiar Imagen</label>
                    <input type="file" name="imagen_producto" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-difDark hover:file:bg-emerald-100 cursor-pointer">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="cerrarModalEdicion()" class="px-4 py-2 text-xs font-semibold bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition">Cancelar</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-difDark hover:bg-emerald-900 rounded-xl shadow transition">Guardar Cambios en BD</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Flotante para Registrar Nuevo Insumo -->
<div id="modalRegistro" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-gray-100 space-y-4">
        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-difPrimary"></i> Registrar Nuevo Insumo Frío
            </h3>
            <button onclick="cerrarModalRegistro()" class="text-gray-400 hover:text-gray-600 text-sm font-bold p-1"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <form action="{{ route('inventario.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Clave de Producto</label>
                    <input type="text" name="clave_producto" placeholder="Ej. IF-004" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Programa</label>
                    <input type="text" name="programa" value="Fríos" readonly class="w-full px-3.5 py-2 text-sm bg-gray-100 border border-gray-200 rounded-xl text-gray-500 font-semibold">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Nombre del Producto</label>
                <input type="text" name="nombre_producto" placeholder="Ej. Galletas Integrales" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Lote</label>
                    <input type="text" name="lote" placeholder="Ej. LT-2026-F04" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Stock Disponible</label>
                    <input type="number" step="0.01" name="cant_disponible" placeholder="250" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Fecha de Caducidad</label>
                    <input type="date" name="fec_caduca" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Unidad de Medida</label>
                    <input type="text" name="unidad_medida" placeholder="Piezas / Paquetes" class="w-full px-3.5 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" required>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-600 mb-1">Imagen del Producto</label>
                <input type="file" name="imagen_producto" accept="image/*" class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-difDark hover:file:bg-emerald-100 cursor-pointer">
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="cerrarModalRegistro()" class="px-4 py-2 text-xs font-semibold bg-gray-100 text-gray-600 rounded-xl hover:bg-gray-200 transition">Cancelar</button>
                <button type="submit" class="px-5 py-2 text-xs font-bold text-white bg-difDark hover:bg-emerald-900 rounded-xl shadow transition">Registrar en BD</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function filtrarInsumos() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        document.querySelectorAll('.card-insumo').forEach(card => {
            const container = card.closest('.perspective-container');
            container.style.display = card.innerText.toLowerCase().includes(input) ? "" : "none";
        });
    }

    function abrirModalEdicion(idLote, nombre, lote, stock, caduca) {
        const modal = document.getElementById('modalEdicion');
        const form = document.getElementById('formEdicion');
        form.action = `/inventario/frios/${idLote}`;
        document.getElementById('editNombre').value = nombre;
        document.getElementById('editLote').value = lote;
        document.getElementById('editStock').value = stock;
        document.getElementById('editCaduca').value = caduca;
        modal.classList.remove('hidden');
    }

    function cerrarModalEdicion() {
        document.getElementById('modalEdicion').classList.add('hidden');
    }

    function abrirModalRegistro() {
        document.getElementById('modalRegistro').classList.remove('hidden');
    }

    function cerrarModalRegistro() {
        document.getElementById('modalRegistro').classList.add('hidden');
    }
</script>
@endpush