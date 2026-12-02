<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIADE - Sistema Integral de Administración de Desayunos Escolares | DIF Almoloya de Juárez 2026</title>
    <!-- FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- SweetAlert2 para alertas y modales modernos -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        difDark: '#1b4d3e',
                        difPrimary: '#235e4e',
                        difAccent: '#2e7d32',
                        difLight: '#f4f6f9',
                        difGold: '#c5a059'
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-difLight font-sans text-gray-800 antialiased min-h-screen flex flex-col">

    <!-- Header Principal -->
    <header class="bg-white text-gray-800 shadow-sm sticky top-0 z-30 border-b-2 border-difDark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-col md:flex-row justify-between items-center">
            
            <!-- Sección de Logos e Identidad Institucional -->
            <div class="flex items-center space-x-3 mb-2 md:mb-0">
                <div class="flex items-center justify-center h-12 w-auto">
                    <img src="{{ asset('img/estado.png') }}" alt="Gobierno del Estado de México" class="h-11 w-auto object-contain" onerror="this.style.display='none'">
                </div>
                <div class="flex items-center justify-center h-12 w-auto">
                    <img src="{{ asset('img/difestado.png') }}" alt="DIF Estado de México" class="h-10 w-auto object-contain" onerror="this.style.display='none'">
                </div>
                <div class="flex items-center justify-center h-12 w-auto">
                    <img src="{{ asset('img/meex.png') }}" alt="Gobierno Municipal Almoloya de Juárez" class="h-14 w-auto object-contain" onerror="this.style.display='none'">
                </div>
                <div class="flex items-center justify-center h-12 w-auto">
                    <img src="{{ asset('img/200yaersal.png') }}" alt="Gobierno Municipal Almoloya de Juárez" class="h-11 w-auto object-contain" onerror="this.style.display='none'">
                </div>
                <div class="flex items-center justify-center h-12 w-auto">
                    <img src="{{ asset('img/logodif.png') }}" alt="DIF Municipal Almoloya de Juárez" class="h-10 w-auto object-contain" onerror="this.style.display='none'">
                </div>
                <div class="flex items-center justify-center h-12 w-auto">
                    <img src="{{ asset('img/siadelogo.png') }}" alt="Logo SIADE" class="h-10 w-auto object-contain" onerror="this.style.display='none'">
                </div>
                <div class="border-l border-gray-300 pl-3 hidden lg:block">
                    <p class="text-[12px] text-gray-500 leading-tight">Sistema Integral de Administración<br>de Desayunos Escolares</p>
                </div>
            </div>

            <!-- Perfil de Usuario Dinámico y Menú Desplegable -->
            <div class="flex items-center space-x-4">
                <div class="text-right hidden sm:block">
                    <p class="text-[10px] text-gray-500">Rol Operativo Activo</p>
                    <p class="text-xs font-bold text-difDark">
                        {{ session('usuario_nombre', 'Crystal Fríos (Admin)') }}
                    </p>
                </div>

                <!-- Menú Desplegable de Roles y Sesión -->
                <div class="relative group">
                    <button class="flex items-center space-x-2.5 bg-gray-50 hover:bg-gray-100 px-3 py-1.5 rounded-full border border-gray-200 transition cursor-pointer focus:outline-none">
                        <div class="w-7 h-7 rounded-full bg-emerald-100 text-difDark flex items-center justify-center text-xs font-bold">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-xs font-semibold text-gray-800 leading-none">Mi Cuenta / Rol</p>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 ml-1"></i>
                    </button>

                    <!-- Opciones desplegables -->
                    <div class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 hidden group-hover:block z-50">
                        <div class="px-4 py-2 border-b border-gray-100 text-[10px] font-bold text-gray-400 uppercase">Cambiar Operador Rápido</div>
                        
                        <form action="{{ route('cambiar.rol') }}" method="POST">
                            @csrf
                            <button type="submit" name="operador" value="Crystal Fríos" class="w-full text-left px-4 py-2 text-xs font-medium text-gray-700 hover:bg-emerald-50 hover:text-difDark transition">Crystal Fríos (Admin)</button>
                            <button type="submit" name="operador" value="Antonella Calientes" class="w-full text-left px-4 py-2 text-xs font-medium text-gray-700 hover:bg-emerald-50 hover:text-difDark transition">Antonella Calientes</button>
                            <button type="submit" name="operador" value="Chofer 1" class="w-full text-left px-4 py-2 text-xs font-medium text-gray-700 hover:bg-emerald-50 hover:text-difDark transition">Chofer 1</button>
                            <button type="submit" name="operador" value="Comité" class="w-full text-left px-4 py-2 text-xs font-medium text-gray-700 hover:bg-emerald-50 hover:text-difDark transition">Comité</button>
                            <button type="submit" name="operador" value="Plantel Escolar" class="w-full text-left px-4 py-2 text-xs font-medium text-gray-700 hover:bg-emerald-50 hover:text-difDark transition">Plantel Escolar</button>
                        </form>

                        <div class="border-t border-gray-100 my-1"></div>

                        <!-- Formulario oculto para Cerrar Sesión -->
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>

                        <!-- Botón de Cerrar Sesión con Modal SweetAlert2 -->
                        <button type="button" onclick="confirmarCerrarSesion()" class="w-full text-left px-4 py-2 text-xs font-bold text-red-600 hover:bg-red-50 transition flex items-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-power-off"></i> Cerrar Sesión
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <!-- Navegación Moderna Reorganizada -->
    <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-[73px] z-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 overflow-x-visible">
            <div class="flex space-x-2 sm:space-x-6 py-3 whitespace-nowrap items-center">
                
                <!-- Inicio -->
                <a href="{{ url('/') }}" class="relative text-sm font-medium {{ request()->is('/') ? 'text-difDark border-difDark font-semibold' : 'text-gray-500 hover:text-difDark border-transparent' }} pb-3 -mb-3 border-b-2 transition">Inicio</a>
                
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" class="relative text-sm font-medium text-gray-500 hover:text-difDark pb-3 -mb-3 border-b-2 border-transparent transition">Dashboard Inteligente</a>
                
                <!-- Escuelas y Rutas -->
                <a href="{{ route('escuelas.index') }}" class="relative text-sm font-medium {{ request()->is('escuelas*') ? 'text-difDark border-difDark font-semibold' : 'text-gray-500 hover:text-difDark border-transparent' }} pb-3 -mb-3 border-b-2 transition">Escuelas y Rutas</a>

                <!-- Submenú 1: Desayunos Fríos -->
                <div class="relative group py-2">
                    <button class="text-sm font-medium text-gray-500 hover:text-difDark flex items-center gap-1.5 focus:outline-none transition py-1">
                        <span>Desayunos Fríos</span>
                        <span class="text-[10px] text-gray-400 group-hover:rotate-180 transition-transform">▼</span>
                    </button>
                    <div class="absolute left-0 mt-1 w-64 bg-white rounded-2xl shadow-xl border border-gray-100 p-2 hidden group-hover:block z-50 space-y-1">
                        <a href="{{ route('escuelas.frios') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-emerald-50 hover:text-difDark transition">Padrón de Escuelas Fríos</a>
                        <a href="{{ route('dotaciones.frios') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-emerald-50 hover:text-difDark transition">Control de Dotaciones Frías</a>
                        <div class="border-t border-gray-100 my-1"></div>
                        <a href="{{ route('recibo.entrega') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-emerald-50 hover:text-difDark transition">Recibo de Entrega</a>
                        <a href="{{ route('inventarios.consumo') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-emerald-50 hover:text-difDark transition">Registro Diario de Consumo</a>
                    </div>
                </div>
                
                <!-- Submenú 2: Desayunos Calientes (Limpio, sin iconos) -->
                <div class="relative group py-2">
                    <button class="text-sm font-medium {{ request()->is('beneficiarios/calientes*') ? 'text-difDark font-semibold' : 'text-gray-500' }} hover:text-difDark flex items-center gap-1.5 focus:outline-none transition py-1">
                        <span>Desayunos Calientes</span>
                        <span class="text-[10px] text-gray-400 group-hover:rotate-180 transition-transform">▼</span>
                    </button>
                    <div class="absolute left-0 mt-1 w-72 bg-white rounded-2xl shadow-xl border border-gray-100 p-2 hidden group-hover:block z-50 space-y-1">
                        <a href="{{ route('beneficiarios.calientes') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-amber-50 hover:text-amber-900 transition">Padrón de Escuelas Calientes</a>
                        <a href="{{ route('beneficiarios.calientes.pase', 1) }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-amber-50 hover:text-amber-900 transition">Registro Diario de Entrega y Consumo</a>
                        <a href="{{ route('beneficiarios.calientes.acta') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-amber-50 hover:text-amber-700 font-semibold rounded-lg transition">Acta de Inicio / Cierre</a>
                        <a href="{{ route('beneficiarios.calientes.acta_integracion') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-amber-50 hover:text-amber-700 font-semibold rounded-lg transition">Acta de Integración del Comité</a>
                        <a href="{{ route('beneficiarios.calientes.acta_supervision') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-amber-50 hover:text-amber-700 font-semibold rounded-lg transition">Acta de Supervisión de Desayunador</a>
                        <a href="{{ route('beneficiarios.calientes.minuta_reunion') }}" class="block px-4 py-2 text-xs text-gray-700 hover:bg-amber-50 hover:text-amber-700 font-semibold rounded-lg transition">Minuta de Reunión de Comités</a>
                        <a href="{{ route('menus.calientes') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-amber-50 hover:text-amber-900 transition">Catálogo de Menús y Cuotas</a>
                    </div>
                </div>

                <!-- Submenú 3: Inventarios y Entregas -->
                <div class="relative group py-2">
                    <button class="text-sm font-medium {{ request()->is('inventario*') || request()->is('incidencias*') ? 'text-difDark font-semibold' : 'text-gray-500' }} hover:text-difDark flex items-center gap-1.5 focus:outline-none transition py-1">
                        <span>Inventarios y Entregas</span>
                        <span class="text-[10px] text-gray-400 group-hover:rotate-180 transition-transform">▼</span>
                    </button>
                    <div class="absolute left-0 mt-1 w-60 bg-white rounded-2xl shadow-xl border border-gray-100 p-2 hidden group-hover:block z-50 space-y-1">
                        <a href="{{ route('inventario.index') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-emerald-50 hover:text-difDark transition">Control de Inventario y Lotes</a>
                        <a href="{{ route('incidencias.index') }}" class="block px-4 py-2.5 text-xs font-medium text-gray-700 rounded-xl hover:bg-emerald-50 hover:text-difDark transition">Registro de Incidencias</a>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    <!-- Contenido Dinámico de cada Vista -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Pie de Página Institucional -->
    <footer class="bg-white border-t border-gray-200 mt-12 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-500 space-y-3 sm:space-y-0">
            <div>
                <p class="font-medium text-gray-700">DIF Municipal de Almoloya de Juárez &copy; 2026</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Coordinación de Alimentación y Nutrición Escolar</p>
            </div>
            <div class="flex items-center space-x-4">
                <span class="inline-flex items-center text-difDark font-medium bg-emerald-50 px-2.5 py-1 rounded-full text-[11px] border border-emerald-100">
                    <i class="fa-solid fa-shield-halved mr-1.5"></i> SIADE v2.0
                </span>
            </div>
        </div>
    </footer>

    <!-- Scripts y Alertas Modernas (SweetAlert2) -->
    <script>
        // Modal de confirmación para Cerrar Sesión
        function confirmarCerrarSesion() {
            Swal.fire({
                title: '¿Estás seguro de que quieres cerrar sesión?',
                text: "Tendrás que volver a ingresar tus credenciales para acceder al SIADE.",
                icon: 'warning',
                iconColor: '#c5a059',
                showCancelButton: true,
                confirmButtonColor: '#1b4d3e',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fa-solid fa-check mr-1"></i> Confirmar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-gray-100 font-sans',
                    title: 'text-lg font-bold text-gray-800',
                    htmlContainer: 'text-xs text-gray-500',
                    confirmButton: 'rounded-xl text-xs font-bold px-5 py-2.5 shadow cursor-pointer',
                    cancelButton: 'rounded-xl text-xs font-semibold px-5 py-2.5 cursor-pointer'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }

        // Alerta de Bienvenida al iniciar sesión o cambiar de operador
        @if(session('success'))
            Swal.fire({
                title: '¡Bienvenido al SIADE!',
                text: "{{ session('success') }}",
                icon: 'success',
                iconColor: '#1b4d3e',
                confirmButtonColor: '#1b4d3e',
                confirmButtonText: 'Continuar',
                timer: 3500,
                timerProgressBar: true,
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border-t-4 border-difDark font-sans',
                    title: 'text-lg font-extrabold text-difDark',
                    htmlContainer: 'text-xs text-gray-600 font-medium',
                    confirmButton: 'rounded-xl text-xs font-bold px-6 py-2 cursor-pointer'
                }
            });
        @endif
    </script>

    @stack('scripts')
</body>
</html>