@extends('layouts.app')

@section('content')
    <!-- 1. Carrusel de Imágenes Institucionales -->
    <div class="relative w-full h-80 sm:h-96 rounded-2xl overflow-hidden shadow-lg bg-gray-900 mb-6 group">
        <div id="carousel-images" class="relative w-full h-full">
            <!-- Slide 1 -->
            <div class="carousel-item absolute inset-0 transition-opacity duration-700 ease-in-out opacity-100">
                <img src="{{ asset('img/ini.PNG') }}" alt="Entrega de Desayunos Escolares" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex flex-col justify-end p-6 md:p-8">
                    <span class="bg-difGold text-white text-xs font-semibold px-2.5 py-1 rounded-md w-max mb-2">Nutrición Infantil</span>
                    <h3 class="text-white text-xl md:text-2xl font-bold">Dotación de Desayunos Escolares de Calidad</h3>
                    <p class="text-gray-200 text-xs md:text-sm mt-1">Garantizando una alimentación saludable para el desarrollo de la niñez en Almoloya de Juárez.</p>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0">
                <img src="{{ asset('img/ninoos.jpg') }}" alt="Desayunos Fríos y Calientes" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex flex-col justify-end p-6 md:p-8"></div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0">
                <img src="{{ asset('img/happy.jpg') }}" alt="Beneficiarios SIADE" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex flex-col justify-end p-6 md:p-8"></div>
            </div>
            <!-- Slide 4 -->
            <div class="carousel-item absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0">
                <img src="{{ asset('img/life.jpg') }}" alt="Beneficiarios SIADE" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex flex-col justify-end p-6 md:p-8"></div>
            </div>
        </div>

        <!-- Botones Carrusel -->
        <button onclick="prevSlide()" class="absolute left-4 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/70 text-white p-3 rounded-full transition backdrop-blur-sm">
            <i class="fa-solid fa-chevron-left text-sm"></i>
        </button>
        <button onclick="nextSlide()" class="absolute right-4 top-1/2 -translate-y-1/2 bg-black/40 hover:bg-black/70 text-white p-3 rounded-full transition backdrop-blur-sm">
            <i class="fa-solid fa-chevron-right text-sm"></i>
        </button>

        <!-- Aviso de Sesión Activa de Prueba -->
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 flex justify-between items-center text-xs">
            <span><i class="fa-solid fa-circle-info mr-2"></i> Estás operando actualmente bajo el perfil de: <strong>{{ session('rol_activo', 'Crystal Fríos') }}</strong></span>
            <span class="text-gray-500 font-medium">Modo Pruebas SIADE v2.0</span>
        </div>

        <!-- Indicadores -->
        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex space-x-2">
            <button onclick="currentSlide(0)" class="carousel-dot w-3 h-3 rounded-full bg-white transition"></button>
            <button onclick="currentSlide(1)" class="carousel-dot w-3 h-3 rounded-full bg-white/50 transition"></button>
            <button onclick="currentSlide(2)" class="carousel-dot w-3 h-3 rounded-full bg-white/50 transition"></button>
            <button onclick="currentSlide(3)" class="carousel-dot w-3 h-3 rounded-full bg-white/50 transition"></button>
        </div>
    </div>

    <!-- 2. Tarjetas de Estadísticas Principales (Conectadas a la Base de Datos) -->
    @php
        $totalEscuelas = DB::table('escuelas_calientes')->count();
        $totalBeneficiarios = DB::table('cat_alumnos_calientes')->count();
        $totalRutas = 8; // Valor base institucional
        $entregasRecientes = DB::table('escuelas_calientes')->orderBy('id', 'desc')->limit(5)->get();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-medium text-gray-500">Escuelas Atendidas</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalEscuelas) }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-difDark flex items-center justify-center text-lg">
                    <i class="fa-solid fa-school"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-emerald-600 font-medium">
                <i class="fa-solid fa-arrow-up mr-1"></i><span>Planteles registrados</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-medium text-gray-500">Beneficiarios Totales</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalBeneficiarios) }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-blue-600 font-medium">
                <i class="fa-solid fa-circle-check mr-1"></i><span>Padrón activo</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-medium text-gray-500">Rutas de Distribución</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalRutas }} Rutas</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-route"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-amber-600 font-medium">
                <i class="fa-solid fa-truck mr-1"></i><span>Cobertura total</span>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-medium text-gray-500">Insumos en Stock</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">Stock Activo</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="mt-3 flex items-center text-xs text-purple-600 font-medium">
                <i class="fa-solid fa-warehouse mr-1"></i><span>Almacén central</span>
            </div>
        </div>
    </div>

    <!-- 3. Distribución Reciente y Áreas Responsables -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Escuelas y Planteles Recientes</h3>
                <span class="text-xs text-gray-400">Actualizado en tiempo real</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-xs text-gray-400 font-semibold uppercase">
                            <th class="py-3 px-2">CCT</th>
                            <th class="py-3 px-2">Escuela</th>
                            <th class="py-3 px-2">Tipo</th>
                            <th class="py-3 px-2">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-gray-50">
                        @forelse($entregasRecientes as $esc)
                        <tr>
                            <td class="py-3 px-2 font-mono text-xs font-semibold text-gray-600">{{ $esc->cct }}</td>
                            <td class="py-3 px-2 font-medium text-gray-700 uppercase">{{ $esc->nom_escuela }}</td>
                            <td class="py-3 px-2"><span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Calientes</span></td>
                            <td class="py-3 px-2">
                                <a href="{{ route('beneficiarios.calientes.pase', $esc->id) }}" class="text-xs font-bold text-amber-600 hover:underline">Ver Formato</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-400 text-xs">No hay registros recientes.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Áreas Responsables</h3>
                <p class="text-xs text-gray-400 mt-0.5 mb-4">Programas institucionales activos:</p>
                
                <div class="space-y-3">
                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50 flex items-start space-x-3">
                        <div class="w-9 h-9 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-snowflake text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-gray-800">Desayunos Fríos</h4>
                            <p class="text-[11px] text-gray-500 mt-0.5">Dir. Mtra. Crystal Miranda B.</p>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-xl border border-gray-100 bg-gray-50 flex items-start space-x-3">
                        <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-fire text-sm"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-gray-800">Desayunos Calientes</h4>
                            <p class="text-[11px] text-gray-500 mt-0.5">Dir. Lic. Antonella</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let currentIndex = 0;
    const items = document.querySelectorAll('.carousel-item');
    const dots = document.querySelectorAll('.carousel-dot');
    let slideInterval = setInterval(nextSlide, 5000);

    function updateCarousel() {
        items.forEach((item, index) => {
            item.classList.toggle('opacity-100', index === currentIndex);
            item.classList.toggle('opacity-0', index !== currentIndex);
        });
        dots.forEach((dot, index) => {
            dot.classList.toggle('bg-white', index === currentIndex);
            dot.classList.toggle('bg-white/50', index !== currentIndex);
        });
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % items.length;
        updateCarousel();
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + items.length) % items.length;
        updateCarousel();
    }

    function currentSlide(index) {
        currentIndex = index;
        updateCarousel();
        resetInterval();
    }

    function resetInterval() {
        clearInterval(slideInterval);
        slideInterval = setInterval(nextSlide, 5000);
    }
</script>
@endpush