@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6 space-y-6">
    
    <!-- Título e Indicadores Ejecutivos -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div>
            <span class="bg-emerald-50 text-difDark border border-emerald-200 text-[11px] font-semibold px-3 py-1 rounded-full uppercase tracking-wider">Módulo de Analítica Avanzada</span>
            <h2 class="text-xl font-extrabold text-gray-800 mt-2">Panel Ejecutivo de Distribución 2026</h2>
            <p class="text-xs text-gray-500">Monitoreo en tiempo real del impacto nutricional y entregas municipales en Almoloya de Juárez</p>
        </div>
        <button onclick="window.print()" class="no-print bg-difDark hover:bg-emerald-900 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow transition flex items-center gap-2">
            <i class="fa-solid fa-file-arrow-down"></i> Exportar Informe Oficial
        </button>
    </div>

    <!-- TARJETAS KPI DE IMPACTO RÁPIDO (Diseño Pro Añadido) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase">Planteles Atendidos</p>
                <h3 class="text-2xl font-extrabold text-gray-800 mt-1">65</h3>
                <span class="text-[10px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded">+4 este mes</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-difDark flex items-center justify-center text-xl">
                <i class="fa-solid fa-school"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase">Beneficiarios Fríos</p>
                <h3 class="text-2xl font-extrabold text-gray-800 mt-1">1,420</h3>
                <span class="text-[10px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded">100% Dotación</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl">
                <i class="fa-solid fa-box-open"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase">Beneficiarios Calientes</p>
                <h3 class="text-2xl font-extrabold text-gray-800 mt-1">850</h3>
                <span class="text-[10px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Comedores activos</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-utensils"></i>
            </div>
        </div>
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-medium text-gray-400 uppercase">Eficiencia Operativa</p>
                <h3 class="text-2xl font-extrabold text-gray-800 mt-1">94.8%</h3>
                <span class="text-[10px] text-emerald-600 font-semibold bg-emerald-50 px-2 py-0.5 rounded">Meta anual</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>
    </div>

    <!-- Grid de Gráficas Interactivas -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Gráfica 1: Distribución por Modalidad -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-difDark"></i> Cobertura por Modalidad de Desayunos
                </h3>
                <span class="text-[11px] text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg">Ciclo Escolar Actual</span>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="chartModalidad"></canvas>
            </div>
        </div>

        <!-- Gráfica 2: Tendencia de Asistencia Semanal -->
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col justify-between">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-bold text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-amber-600"></i> Eficiencia de Entrega Semanal (%)
                </h3>
                <span class="text-[11px] text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg">Últimos 5 días</span>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="chartAsistencia"></canvas>
            </div>
        </div>

    </div>

</div>

<!-- BURBUJA DE CHAT FLOTANTE REPOSICIONADA Y MEJORADA -->
<div class="no-print fixed bottom-8 right-8 z-[9999]">
    <!-- Botón Burbuja -->
    <button onclick="toggleChat()" id="btnChatBurbuja" class="w-16 h-16 bg-difDark hover:bg-emerald-900 text-white rounded-full shadow-2xl flex items-center justify-center text-2xl transition transform hover:scale-110 focus:outline-none border-2 border-white">
        <i class="fa-solid fa-robot"></i>
    </button>

    <!-- Ventana de Chat Flotante -->
    <div id="ventanaChat" class="hidden absolute bottom-20 right-0 w-80 sm:w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col overflow-hidden transition-all duration-300">
        <!-- Header del Chat -->
        <div class="bg-difDark text-white p-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 rounded-full bg-emerald-700 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-brain"></i>
                </div>
                <div>
                    <h4 class="text-xs font-bold leading-tight">Asistente IA - SIADE</h4>
                    <p class="text-[10px] text-emerald-200">En línea | DIF Almoloya 2026</p>
                </div>
            </div>
            <button onclick="toggleChat()" class="text-white hover:text-emerald-200 text-sm focus:outline-none">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Cuerpo del Chat (Mensajes) -->
        <div id="chatMensajes" class="p-4 h-72 overflow-y-auto space-y-3 bg-gray-50 text-xs">
            <div class="flex items-start space-x-2">
                <div class="w-6 h-6 rounded-full bg-difDark text-white flex items-center justify-center text-[10px] flex-shrink-0">IA</div>
                <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 text-gray-700 max-w-[80%]">
                    ¡Hola! Soy tu asistente virtual de SIADE. Pregúntame sobre escuelas, rutas, stock o estadísticas del programa. ¿En qué te ayudo hoy?
                </div>
            </div>
        </div>

        <!-- Input para Escribir -->
        <div class="p-3 bg-white border-t border-gray-200 flex items-center space-x-2">
            <input type="text" id="inputMensaje" onkeypress="verificarEnter(event)" placeholder="Escribe tu consulta aquí..." class="w-full px-3 py-2 text-xs border border-gray-200 rounded-xl focus:outline-none focus:border-difPrimary">
            <button onclick="enviarMensaje()" class="bg-difDark hover:bg-emerald-900 text-white px-3.5 py-2 rounded-xl text-xs transition shadow">
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </div>
    </div>
</div>

<!-- Scripts de Gráficas y Chatbot -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gráfica de Pastel: Modalidad
    const ctxModalidad = document.getElementById('chartModalidad').getContext('2d');
    new Chart(ctxModalidad, {
        type: 'doughnut',
        data: {
            labels: ['Desayunos Fríos (Individual)', 'Desayunos Calientes (Comedor)'],
            datasets: [{
                data: [1420, 850],
                backgroundColor: ['#1b4d3e', '#c5a059'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { font: { family: 'Poppins', size: 11 } } }
            }
        }
    });

    // Gráfica de Líneas: Asistencia Semanal
    const ctxAsistencia = document.getElementById('chartAsistencia').getContext('2d');
    new Chart(ctxAsistencia, {
        type: 'line',
        data: {
            labels: ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes'],
            datasets: [{
                label: 'Escuelas Atendidas (%)',
                data: [92, 95, 89, 97, 94],
                backgroundColor: 'rgba(27, 77, 62, 0.1)',
                borderColor: '#1b4d3e',
                borderWidth: 3,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: false, min: 80, max: 100 }
            },
            plugins: {
                legend: { display: false }
            }
        }
    });

    // Lógica del Chatbot Interactivo
    function toggleChat() {
        const ventana = document.getElementById('ventanaChat');
        ventana.classList.toggle('hidden');
    }

    function verificarEnter(e) {
        if (e.key === 'Enter') {
            enviarMensaje();
        }
    }

    async function enviarMensaje() {
    const input = document.getElementById('inputMensaje');
    const texto = input.value.trim();
    if (!texto) return;

    const contenedor = document.getElementById('chatMensajes');

    // 1. Mostrar mensaje del Usuario en el chat
    contenedor.innerHTML += `
        <div class="flex items-start justify-end space-x-2">
            <div class="bg-difDark text-white p-3 rounded-2xl shadow-sm max-w-[80%]">${texto}</div>
            <div class="w-6 h-6 rounded-full bg-emerald-200 text-difDark flex items-center justify-center text-[10px] font-bold flex-shrink-0">Tú</div>
        </div>
    `;
    input.value = '';
    contenedor.scrollTop = contenedor.scrollHeight;

    // 2. Mostrar indicador de "Escribiendo..." de la IA
    const idCarga = 'typing-' + Date.now();
    contenedor.innerHTML += `
        <div id="${idCarga}" class="flex items-start space-x-2">
            <div class="w-6 h-6 rounded-full bg-difDark text-white flex items-center justify-center text-[10px] flex-shrink-0">IA</div>
            <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 text-gray-400 max-w-[80%] italic">Analizando consulta...</div>
        </div>
    `;
    contenedor.scrollTop = contenedor.scrollHeight;

    try {
        // 3. Petición AJAX (Fetch) al backend de Laravel
        const response = await fetch("{{ route('chatbot.responder') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ mensaje: texto })
        });

        const data = await response.json();

        // Eliminar indicador de carga
        document.getElementById(idCarga).remove();

        // 4. Mostrar respuesta real de la IA
        contenedor.innerHTML += `
            <div class="flex items-start space-x-2">
                <div class="w-6 h-6 rounded-full bg-difDark text-white flex items-center justify-center text-[10px] flex-shrink-0">IA</div>
                <div class="bg-white p-3 rounded-2xl shadow-sm border border-gray-100 text-gray-700 max-w-[80%]">${data.respuesta}</div>
            </div>
        `;
        contenedor.scrollTop = contenedor.scrollHeight;

    } catch (error) {
        document.getElementById(idCarga).remove();
        contenedor.innerHTML += `
            <div class="flex items-start space-x-2">
                <div class="w-6 h-6 rounded-full bg-red-600 text-white flex items-center justify-center text-[10px] flex-shrink-0">!</div>
                <div class="bg-red-50 p-3 rounded-2xl shadow-sm border border-red-100 text-red-600 max-w-[80%]">Ocurrió un error al procesar tu consulta. Inténtalo de nuevo.</div>
            </div>
        `;
    }

    }
</script>
@endsection