@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 space-y-6">

    <!-- Barra de Control y Encabezado -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="flex items-center space-x-3 w-full md:w-auto">
            <a href="{{ url('/inventario') }}" class="p-2.5 bg-gray-50 hover:bg-emerald-50 rounded-xl text-difDark border border-gray-200 transition" title="Volver a Inventarios">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div>
                <h2 class="text-lg font-bold text-gray-800">
                    Catálogo - Desayunos Calientes (Despensa)
                </h2>
                <p class="text-xs text-gray-500">Padrón de leguminosas, cereales, atún, semillas y pastas en stock.</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3 w-full md:w-auto">
            <div class="relative flex-1 md:w-72">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" id="searchInput" onkeyup="filtrarCards()" placeholder="Buscar producto o lote..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
            </div>
            <button onclick="abrirModalCrear()" class="bg-difDark hover:bg-emerald-900 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow transition whitespace-nowrap flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Registrar Producto
            </button>
        </div>
    </div>

    <!-- Alerta de éxito general -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold">
        {{ session('success') }}
    </div>
    @endif

    <!-- Rejilla Dinámica desde MySQL -->
    <div id="gridInsumos" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 pt-2">
        @foreach($insumos as $item)
        <div class="card-insumo bg-white rounded-2xl shadow-sm hover:shadow-2xl border border-gray-200/80 p-5 transition-all duration-300 flex flex-col justify-between group relative overflow-hidden">
            <div>
                <div class="flex justify-between items-center mb-3">
                    <span class="font-mono text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 px-2.5 py-1 rounded-lg">{{ $item->codigo }}</span>
                    <span class="text-[10px] font-semibold bg-emerald-50 text-emerald-700 px-2.5 py-0.5 rounded-full border border-emerald-100">{{ $item->caducidad }}</span>
                </div>
                <div class="my-3 h-32 rounded-2xl bg-gradient-to-b from-amber-50/60 to-orange-50/30 flex items-center justify-center relative overflow-visible">
                    <img src="{{ asset('img/' . ($item->imagen ?? 'frijoles.jpg')) }}" alt="{{ $item->nombre }}" class="h-28 w-auto object-contain transition-all duration-500 ease-out transform group-hover:scale-125 group-hover:-translate-y-3 group-hover:drop-shadow-xl" onerror="this.src='{{ asset('img/frijoles.jpg') }}'">
                    <span class="absolute bottom-1 right-2 text-[9px] font-bold text-amber-900 bg-white/90 backdrop-blur px-2 py-0.5 rounded shadow-sm border border-amber-100 z-10">Lote: {{ $item->lote }}</span>
                </div>
                <h3 class="card-nombre text-sm font-bold text-gray-800 mb-1">{{ $item->nombre }}</h3>
                <p class="text-xs text-gray-400 mb-3">Almacén Central • {{ $item->unidad }}</p>
                <div class="space-y-1 bg-gray-50 p-2.5 rounded-xl border border-gray-100 mb-3">
                    <div class="flex justify-between text-xs font-semibold">
                        <span class="text-gray-500">Stock:</span>
                        <span class="text-difDark font-bold">{{ number_format($item->stock) }} {{ $item->unidad }}</span>
                    </div>
                    <div class="w-full bg-gray-200 h-1.5 rounded-full overflow-hidden">
                        @php $porcentaje = min(100, ($item->stock / 50) * 100); @endphp
                        <div class="{{ $item->stock <= 15 ? 'bg-amber-500' : 'bg-difDark' }} h-full rounded-full" style="width: {{ $porcentaje }}%;"></div>
                    </div>
                </div>
            </div>
            <div class="pt-2 border-t border-gray-100 flex justify-between items-center text-xs">
                @if($item->stock <= 15)
                    <span class="text-[10px] text-amber-700 font-medium bg-amber-50 px-2 py-0.5 rounded"><i class="fa-solid fa-clock mr-1"></i>Stock Bajo / Atención</span>
                @else
                    <span class="text-[10px] text-emerald-700 font-medium bg-emerald-50 px-2 py-0.5 rounded"><i class="fa-solid fa-shield mr-1"></i>Óptimo</span>
                @endif
                <div class="flex space-x-1">
                    <button type="button" onclick="abrirModalEditar({{ json_encode($item) }})" class="text-difPrimary p-1.5 hover:bg-emerald-50 rounded-lg transition" title="Editar">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <!-- Botón que activa el modal bonito de eliminación -->
                    <button type="button" onclick="abrirModalEliminar({{ $item->id }}, '{{ $item->nombre }}')" class="text-gray-400 hover:text-red-600 p-1.5 hover:bg-red-50 rounded-lg transition" title="Eliminar">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Mensaje cuando el producto buscado no existe -->
    <div id="sinResultados" class="hidden bg-amber-50 border border-amber-200 text-amber-800 p-8 rounded-2xl text-center space-y-2 shadow-sm">
        <i class="fa-solid fa-box-open text-3xl mb-1 text-amber-600"></i>
        <h3 class="text-sm font-extrabold uppercase">El producto no está en existencia</h3>
        <p class="text-xs text-amber-700">No se encontró ningún insumo ni lote que coincida con tu búsqueda en el catálogo de desayunos calientes.</p>
    </div>

</div>

<!-- Modal Registrar / Editar Producto -->
<div id="modalCaliente" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 relative max-h-[90vh] overflow-y-auto">
        <h3 class="text-lg font-bold text-gray-800 mb-4" id="modalTitulo">Registrar Insumo Caliente</h3>
        
        @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 p-3 rounded-xl text-xs mb-3 font-semibold">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        
        <form id="formCaliente" action="{{ route('inventarios.calientes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Código de Insumo</label>
                <input type="text" name="codigo" id="inpCod" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" placeholder="Ej. IC-012">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Nombre del Producto / Insumo</label>
                <input type="text" name="nombre" id="inpNombre" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" placeholder="Ej. Avena Integral">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Número de Lote</label>
                <input type="text" name="lote" id="inpLote" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" placeholder="Ej. LT-2026-C12">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Fecha de Caducidad</label>
                <input type="text" name="caducidad" id="inpCaducidad" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" placeholder="DD/MM/AAAA">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Stock Disponible</label>
                <input type="number" name="stock" id="inpStock" min="0" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" placeholder="Cantidad numérica (mínimo 0)">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Unidad de Medida</label>
                <input type="text" name="unidad" id="inpUnidades" required class="w-full px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary" placeholder="Ej. Kg, Bolsas, Paquetes">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Imagen del Producto (Desde tu explorador)</label>
                <input type="file" name="imagen" accept="image/*" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100 cursor-pointer">
                <p class="text-[10px] text-gray-400 mt-1">Formatos permitidos: JPG, PNG, WEBP. Si no seleccionas ninguna, se asignará una por defecto.</p>
            </div>
            
            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="cerrarModal()" class="px-4 py-2 text-sm bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition">Cancelar</button>
                <button type="submit" class="px-4 py-2 text-sm bg-difDark hover:bg-emerald-900 text-white rounded-xl transition shadow">Guardar Insumo</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Bonito de Confirmación de Eliminación (Adiós alerta fea) -->
<div id="modalEliminar" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50 backdrop-blur-sm">
    <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6 text-center space-y-4 border border-gray-100">
        <div class="w-12 h-12 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto text-xl shadow-inner">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <div>
            <h3 class="text-base font-extrabold text-gray-900">¿Eliminar Insumo?</h3>
            <p class="text-xs text-gray-500 mt-1">Estás a punto de eliminar <strong id="nombreInsumoEliminar" class="text-gray-800"></strong> del catálogo permanente.</p>
        </div>
        <div class="flex justify-center gap-2 pt-2">
            <button type="button" onclick="cerrarModalEliminar()" class="w-full px-4 py-2.5 text-xs font-bold bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl transition">Cancelar</button>
            <form id="formEliminar" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-2.5 text-xs font-bold bg-red-600 hover:bg-red-700 text-white rounded-xl transition shadow">Sí, Eliminar</button>
            </form>
        </div>
    </div>
</div>

<script>
    function abrirModalCrear() {
        document.getElementById('modalTitulo').innerText = "Registrar Insumo Caliente";
        document.getElementById('formCaliente').action = "{{ route('inventarios.calientes.store') }}";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('formCaliente').reset();
        document.getElementById('modalCaliente').classList.remove('hidden');
    }

    function abrirModalEditar(item) {
        document.getElementById('modalTitulo').innerText = "Editar Insumo Caliente";
        document.getElementById('formCaliente').action = `/inventarios/calientes/${item.id}`;
        document.getElementById('formMethod').value = "PUT";
        
        document.getElementById('inpCod').value = item.codigo;
        document.getElementById('inpNombre').value = item.nombre;
        document.getElementById('inpLote').value = item.lote;
        document.getElementById('inpCaducidad').value = item.caducidad;
        document.getElementById('inpStock').value = item.stock;
        document.getElementById('inpUnidades').value = item.unidad;
        
        document.getElementById('modalCaliente').classList.remove('hidden');
    }

    function cerrarModal() {
        document.getElementById('modalCaliente').classList.add('hidden');
    }

    // Funciones para el modal bonito de eliminación
    function abrirModalEliminar(id, nombre) {
        document.getElementById('nombreInsumoEliminar').innerText = nombre;
        document.getElementById('formEliminar').action = `/inventarios/calientes/${id}`;
        document.getElementById('modalEliminar').classList.remove('hidden');
    }

    function cerrarModalEliminar() {
        document.getElementById('modalEliminar').classList.add('hidden');
    }

    function filtrarCards() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.card-insumo');
        const mensajeVacio = document.getElementById('sinResultados');
        let visibles = 0;

        cards.forEach(card => {
            const texto = card.innerText.toLowerCase();
            if (texto.includes(input)) {
                card.style.display = "";
                visibles++;
            } else {
                card.style.display = "none";
            }
        });

        if (visibles === 0) {
            mensajeVacio.classList.remove('hidden');
        } else {
            mensajeVacio.classList.add('hidden');
        }
    }
</script>
@endsection