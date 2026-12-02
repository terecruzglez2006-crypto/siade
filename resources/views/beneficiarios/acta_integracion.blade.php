@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6 space-y-6 print:py-0 print:max-w-none print:m-0">

    <!-- Botones de Acción (Se ocultan al imprimir) -->
    <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-gray-100 print:hidden">
        <div>
            <h1 class="text-sm font-bold text-gray-900">Acta de Integración del Comité de Desayunos Escolares</h1>
            <p class="text-[11px] text-gray-500">Formato oficial idéntico al PDF con autocompletado y firmas digitales.</p>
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
                    <p class="font-semibold text-gray-800">Departamento de Desayunos Comunitarios</p>
                </div>
            </div>

            <!-- Título -->
            <div class="text-center pt-1">
                <h2 class="font-black text-xs uppercase tracking-wider text-gray-900 bg-amber-50 py-1.5 border border-amber-200">
                    ACTA DE INTEGRACIÓN DEL COMITÉ DE DESAYUNOS ESCOLARES
                </h2>
            </div>

            <!-- Tabla de Datos Generales -->
            <div class="space-y-1">
                <h3 class="font-bold text-[10px] text-gray-800 uppercase">DATOS GENERALES</h3>
                <table class="w-full border-collapse border border-gray-400 text-[9.5px]">
                    <tbody>
                        <tr>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50 w-1/4">MODALIDAD DEL PROGRAMA</td>
                            <td class="border border-gray-400 p-2" colspan="3">
                                <label class="flex items-center gap-2 cursor-pointer font-bold">
                                    <input type="checkbox" checked class="text-black rounded"> DESAYUNO ESCOLAR CALIENTE
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50">MUNICIPIO:</td>
                            <td class="border border-gray-400 p-2" colspan="3">
                                <input type="text" id="inputMunicipio" value="Almoloya de Juárez" class="w-full border-b border-gray-400 bg-transparent font-semibold px-1 focus:outline-none">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50">NOMBRE DE LA ESCUELA:</td>
                            <td class="border border-gray-400 p-2" colspan="3">
                                <input type="text" id="inputNombreEscuela" placeholder="Seleccione escuela..." class="w-full border-b border-gray-400 bg-transparent font-semibold px-1 uppercase focus:outline-none">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50">UBICACIÓN:</td>
                            <td class="border border-gray-400 p-2" colspan="3">
                                <input type="text" id="inputLocalidad" placeholder="Localidad..." class="w-full border-b border-gray-400 bg-transparent font-semibold px-1 uppercase focus:outline-none">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50">C.C.T.:</td>
                            <td class="border border-gray-400 p-2">
                                <input type="text" id="inputCct" placeholder="CCT" class="w-full border-b border-gray-400 bg-transparent font-semibold font-mono px-1 uppercase focus:outline-none">
                            </td>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50 w-1/6">TURNO:</td>
                            <td class="border border-gray-400 p-2">
                                <input type="text" value="MATUTINO" class="w-full border-b border-gray-400 bg-transparent font-semibold px-1 uppercase focus:outline-none">
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50">NIVEL EDUCATIVO:</td>
                            <td class="border border-gray-400 p-2" colspan="3">
                                <div class="flex flex-wrap gap-4 font-medium">
                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" class="rounded"> Jardín de Niños</label>
                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" checked class="rounded"> Primaria</label>
                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" class="rounded"> Secundaria</label>
                                    <label class="flex items-center gap-1 cursor-pointer"><input type="checkbox" class="rounded"> CAM</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50">FECHA:</td>
                            <td class="border border-gray-400 p-2">
                                <input type="text" value="{{ date('d / m / Y') }}" class="w-full border-b border-gray-400 bg-transparent font-semibold text-center focus:outline-none">
                            </td>
                            <td class="border border-gray-400 p-2 font-bold bg-gray-50">Cuota de recuperación:</td>
                            <td class="border border-gray-400 p-2">
                                <div class="flex items-center gap-1">
                                    <span>$</span>
                                    <input type="text" value="0.00" class="w-20 border-b border-gray-400 bg-transparent font-semibold text-center focus:outline-none">
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Tabla de Integrantes del Comité -->
            <div class="space-y-1 pt-2">
                <h3 class="font-extrabold text-gray-900 uppercase">INTEGRANTES DEL COMITÉ</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse border border-gray-400 text-[9px]">
                        <thead>
                            <tr class="bg-gray-100 font-bold text-center uppercase">
                                <th class="border border-gray-400 p-1.5 w-1/5">CARGO</th>
                                <th class="border border-gray-400 p-1.5 w-1/4">NOMBRE</th>
                                <th class="border border-gray-400 p-1.5 w-1/4">DOMICILIO</th>
                                <th class="border border-gray-400 p-1.5 w-1/12">NO. TELEFÓNICO</th>
                                <th class="border border-gray-400 p-1.5 w-1/12 text-[7px] leading-tight">RECIBIÓ FUNCIONES Y COMPROMISOS</th>
                                <th class="border border-gray-400 p-1.5 w-1/6">FIRMA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $cargosComite = [
                                    "PRESIDENTE",
                                    "TESORERO (A)",
                                    "RESPONSABLE DE NUTRICION Y EDUCACION ALIMENTARIA",
                                    "RESPONSABLE DE CALIDAD ALIMENTARIA",
                                    "RESPONSABLE DE VIGILANCIA NUTRICIONAL",
                                    "RESPONSABLE DE HUERTO ESCOLAR"
                                ];
                            @endphp

                            @foreach($cargosComite as $index => $cargo)
                            <tr>
                                <td class="border border-gray-400 p-1.5 font-bold bg-gray-50/50 text-[8.5px]">{{ $cargo }}</td>
                                <td class="border border-gray-400 p-1"><input type="text" placeholder="Nombre..." class="w-full border-b border-gray-300 bg-transparent py-0.5 px-1 focus:outline-none text-[9px]"></td>
                                <td class="border border-gray-400 p-1"><input type="text" placeholder="Domicilio..." class="w-full border-b border-gray-300 bg-transparent py-0.5 px-1 focus:outline-none text-[9px]"></td>
                                <td class="border border-gray-400 p-1"><input type="text" placeholder="Teléfono..." class="w-full border-b border-gray-300 bg-transparent py-0.5 px-1 focus:outline-none text-[9px]"></td>
                                <td class="border border-gray-400 p-1 text-center"><input type="checkbox" class="rounded"></td>
                                <td class="border border-gray-400 p-1 relative h-10">
                                    <canvas id="canvas-com-{{ $index }}" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                                    <span id="placeholder-com-{{ $index }}" class="text-[7px] text-gray-400 pointer-events-none absolute inset-0 flex items-center justify-center print:hidden">Firme aquí</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="text-right text-[8px] text-gray-500 font-semibold">Página 1 de 4</div>
        </div>

        <!-- ================= PÁGINA 2 & 3 (TABLAS DE FUNCIONES OFICIALES) ================= -->
        <div class="space-y-4 pb-8 border-b-2 border-gray-300 text-[8.5px] page-break">
            
            <div class="flex justify-between items-center border-b pb-2">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('img/estado.png') }}" class="h-6 object-contain">
                    <img src="{{ asset('img/difestado.png') }}" class="h-6 object-contain">
                </div>
                <div class="text-right text-[7px] text-gray-500 font-semibold">Departamento de Desayunos Comunitarios</div>
            </div>

            <table class="w-full border-collapse border border-gray-400 text-[8.5px]">
                <tbody>
                    <!-- FUNCIONES GENERALES -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 w-1/4 align-top">
                            FUNCIONES GENERALES DE LOS COMITES DE DESAYUNOS ESCOLARES DE LOS PLANTELES EDUCATIVOS
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> El Comité de Desayunos Escolares, deberá permanecer activo hasta su ratificación o conformación de un nuevo Comité, con la finalidad de que no deje de operar el Programa al inicio de cada ciclo escolar y en caso de permanecer las mismas personas deberán cambiar las funciones de los integrantes del Comité de Desayunos Escolares si desean seguir participando en el mismo;</p>
                            <p><strong>b)</strong> Las personas integrantes del Comité de Desayunos Escolares que se forme en asamblea, no deben de ocupar cargo de representación popular, ni ser servidoras o servidores públicos en alguno de los tres órdenes de gobierno, asociación partidista, política o religiosa;</p>
                            <p><strong>c)</strong> Recibir, resguardar y dar el manejo adecuado a los insumos alimentarios, no almacenando sustancias nocivas que pongan en riesgo la integridad y calidad de los insumos;</p>
                            <p><strong>d)</strong> En caso de existir irregularidades en los insumos alimentarios, no deberán aceptarlos y notificará a la Sistema Municipal DIF;</p>
                            <p><strong>e)</strong> Cualquier alteración que sufran los insumos por mal manejo, el Comité de Desayunos Escolares tendrá que reponer los insumos dañados o faltantes;</p>
                            <p><strong>f)</strong> Difundir en el plantel escolar y con las madres y padres de familia de las personas beneficiadas, la información proporcionada por la Sistema Municipal DIF, referente a educación y orientación alimentaria, que permita fomentar estilos de vida saludables.</p>
                            <p><strong>g)</strong> Entregar al SMDIF el "Formato de registro del consumo diario de Desayuno Escolar" durante los primeros 5 días del mes posterior a la entrega.</p>
                        </td>
                    </tr>

                    <!-- EN EL CASO DE LOS DESAYUNOS ESCOLARES CALIENTES -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 align-top">
                            EN EL CASO DE LOS DESAYUNOS ESCOLARES CALIENTES
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> Recibir los insumos alimenticios, deberán verificar cantidad de recepción, así como la caducidad de cada uno de los insumos y calidad de los mismos, ya que a partir de la recepción el Comité es responsable del uso y manejo de los mismos;</p>
                            <p><strong>b)</strong> Cumplir con los hábitos de higiene para el consumo de alimentos y prepararlos conforme a las directrices de higiene y sanidad, así como a los Criterios de Calidad Nutricia.</p>
                            <p><strong>c)</strong> Realizar acciones de aseguramiento de la calidad y preparación de alimentos y buenas prácticas de almacenamiento;</p>
                            <p><strong>d)</strong> Elaborar un inventario de insumos, equipo y utensilios del Desayunador Escolar al inicio y término de periodos vacacionales y/o de manera semestral;</p>
                            <p><strong>e)</strong> Organizar la adecuación del área física donde se elaboran y almacenan los alimentos, de acuerdo a las directrices de prácticas de higiene y sanidad en la preparación de alimentos;</p>
                            <p><strong>f)</strong> Realizar periódicamente asambleas para evaluar el desarrollo del Programa y realizar los ajustes necesarios;</p>
                            <p><strong>g)</strong> Implementar una libreta de control foliado o libro florete en el cual se registren los ingresos y egresos diarios de las raciones alimentarias;</p>
                            <p><strong>h)</strong> Al término de su gestión, el Comité de Desayunos Escolares Calientes deberá presentar de manera escrita un estado financiero del Desayunador Escolar y realizará la entrega de las llaves del local, el inventario de los productos, utensilios y/o mobiliario o equipo, en donde se encuentra instalado.</p>
                        </td>
                    </tr>

                    <!-- DEL PRESIDENTE -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 align-top">
                            DEL PRESIDENTE
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> Promover la integración del Comité, debiendo renovarse o ratificarse cada ciclo escolar. Al momento de realizar cambios de personal en el comité, se solicita se realice la entrega de equipo y mobiliario, así como el espacio físico al comité entrante.</p>
                            <p><strong>b)</strong> Llenar en coordinación con el director del plantel, el padrón de beneficiarios, así como cualquier otra documentación requerida por el SEDIF y/o SMDIF y entregarla en tiempo y forma a la autoridad correspondiente.</p>
                            <p><strong>c)</strong> Proporcionar información verídica de acuerdo con lo que se le solicite en el padrón de beneficiarios.</p>
                            <p><strong>d)</strong> Coordinar la recepción, revisar la calidad y la cantidad de los insumos alimenticios entregados por el SEDIF y/o SMDIF, así como firmar y sellar los documentos comprobatorios de cada entrega.</p>
                            <p><strong>e)</strong> Resguardar y mantener en óptimas condiciones el equipo, mobiliario, utensilios y espacio físico.</p>
                            <p><strong>f)</strong> Asistir y participar en los cursos de capacitación convocados por el SEDIF y/o SMDIF, con el propósito de operar correctamente el programa.</p>
                            <p><strong>g)</strong> Ser el enlace directo entre la escuela y el SMDIF y/o H. Ayuntamiento en coordinación con las autoridades locales.</p>
                        </td>
                    </tr>

                    <!-- DEL TESORERO (A) -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 align-top">
                            DEL TESORERO (A)
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> Promover entre los padres de familia de los menores beneficiarios, que cumplan con su obligación de aportar el mecanismo de responsabilidad.</p>
                            <p><strong>b)</strong> Utilizar los recursos para el fortalecimiento del programa y la adquisición de los productos perecederos que complementarán los menús, de preferencia frutas y verduras frescas, además de otros gastos de operación.</p>
                            <p><strong>c)</strong> Se sugiere llevar una bitácora donde se registre la contraprestación de los padres de familia y el manejo de la misma.</p>
                            <p><strong>d)</strong> Todos los acuerdos que se tomen respecto a la contraprestación, deben quedar asentados en minuta firmada por parte de los padres de familia.</p>
                            <p><strong>e)</strong> Asistir y participar en los cursos de capacitación convocados por el SEDIF y/o SMDIF, con el propósito de operar correctamente el programa.</p>
                        </td>
                    </tr>

                    <!-- RESPONSABLE DE NUTRICION Y EDUCACION ALIMENTARIA -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 align-top">
                            RESPONSABLE DE NUTRICION Y EDUCACION ALIMENTARIA
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> Vigilar que los insumos alimenticios sean de uso exclusivo para el consumo de los escolares y la preparación de los alimentos en modalidad caliente.</p>
                            <p><strong>b)</strong> En el caso de la Alimentación Escolar en modalidad caliente, coordinar la preparación y entrega a los beneficiarios de los alimentos de lunes a viernes al inicio de la jornada escolar, o bien, el horario más conveniente establecido en asamblea de padres de familia, y contribuyendo al adecuado estado de nutrición y rendimiento de la población escolar.</p>
                            <p><strong>c)</strong> Verificar y promover que las preparaciones de alimentos sean de acuerdo con los menús cíclicos entregados por el SEDIF y/o el SMDIF.</p>
                            <p><strong>d)</strong> Asistir y participar en los cursos de capacitación convocados por el SEDIF y/o SMDIF, con el propósito de operar correctamente el programa.</p>
                            <p><strong>e)</strong> Verificar que los alimentos adquiridos con recursos externos al programa, sean los permitidos en la EIASADC, favoreciendo la buena nutrición de los beneficiarios.</p>
                            <p><strong>f)</strong> Promover entre el comité, padres de familia y alumnos, la continuidad de las acciones de orientación y educación alimentaria implementadas en la escuela por parte del SEDIF o SMDIF.</p>
                        </td>
                    </tr>

                    <!-- RESPONSABLE DE CALIDAD ALIMENTARIA -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 align-top">
                            RESPONSABLE DE CALIDAD ALIMENTARIA
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> Revisar que la caducidad y los envases de los insumos alimenticios se encuentren vigentes y en buen estado al momento de la recepción y antes de ser utilizados.</p>
                            <p><strong>b)</strong> Almacenar los insumos alimenticios en un área exclusiva, así como registrar Primeras Entradas - Primeras Salidas (PEPS), atendiendo a las recomendaciones contenidas en la Guía de Inocuidad.</p>
                            <p><strong>c)</strong> Verificar que las personas que preparen los alimentos cumplan con utilizar delantal, cabello recogido, cofia, uñas recortadas, limpias y sin esmalte, acudir aseadas, sin joyería, lavarse las manos antes, durante y después de la preparación de los alimentos, entre otros.</p>
                            <p><strong>d)</strong> Asegurar que la limpieza y desinfección de los utensilios y equipos de cocina y superficies, se realice antes, durante y al finalizar la preparación de los alimentos.</p>
                            <p><strong>e)</strong> Vigilar y promover que los beneficiarios se laven las manos antes y después de consumir los alimentos.</p>
                            <p><strong>f)</strong> Asistir y participar en los cursos de capacitación convocados por el SEDIF y/o SMDIF, con el propósito de operar correctamente el programa.</p>
                        </td>
                    </tr>

                    <!-- RESPONSABLE DE VIGILANCIA NUTRICIONAL -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 align-top">
                            RESPONSABLE DE VIGILANCIA NUTRICIONAL
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> Ser enlace entre la escuela y el SMDIF o SEDIF para facilitar la Evaluación del Estado Nutricional de las niñas y niños del plantel educativo.</p>
                            <p><strong>b)</strong> Apoyar al personal del SEDIF, SMDIF, Secretaría de Salud o profesores, en la Evaluación del Estado Nutricional, así como aplicación de encuestas a las niñas y niños del centro escolar, o padres de familia en los casos que aplique.</p>
                            <p><strong>c)</strong> Resguardar las cédulas utilizadas para la Evaluación del Estado Nutricional obtenidas en la escuela.</p>
                            <p><strong>d)</strong> Entregar el concentrado de la Evaluación del Estado Nutricional al SEDIF y/o SMDIF según corresponda.</p>
                            <p><strong>e)</strong> Asistir y participar en los cursos de capacitación convocados por el SEDIF y/o SMDIF, con el propósito de operar correctamente el programa.</p>
                        </td>
                    </tr>

                    <!-- RESPONSABLE DE HUERTO ESCOLAR -->
                    <tr>
                        <td class="border border-gray-400 p-2 font-bold bg-gray-50 align-top">
                            RESPONSABLE DE HUERTO ESCOLAR
                        </td>
                        <td class="border border-gray-400 p-2 space-y-1 align-top">
                            <p><strong>a)</strong> Asistir y participar en las capacitaciones y asesorías proporcionadas por el SEDIF, SMDIF o instituciones involucradas, en el manejo y mantenimiento del huerto escolar pedagógico.</p>
                            <p><strong>b)</strong> Coordinar las labores para dar mantenimiento al huerto durante el periodo escolar y vacacional con el apoyo de padres de familia, profesores involucrados, así como alumnos.</p>
                            <p><strong>c)</strong> Alentar a los profesores sobre el uso del huerto como recurso de aprendizaje para los alumnos.</p>
                            <p><strong>d)</strong> Elaborar una bitácora de seguimiento al huerto escolar pedagógico, describiendo los periodos de siembra y cosecha, variedades sembradas, acciones de mantenimiento, capacitaciones recibidas, actividades sobre el uso del huerto en materias escolares, entre otras, para dar continuidad a las acciones realizadas en cada ciclo escolar.</p>
                            <p><strong>e)</strong> Asistir y participar en los cursos de capacitación convocados por el SEDIF y/o SMDIF, con el propósito de operar correctamente el programa.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="text-right text-[8px] text-gray-500 font-semibold">Páginas 2 y 3 de 4</div>
        </div>

        <!-- ================= PÁGINA 4 (VALIDACIÓN Y FIRMAS) ================= -->
        <div class="space-y-4 pt-2">
            <h3 class="font-black text-xs uppercase text-center text-gray-900 bg-amber-50 py-1.5 border border-amber-200">
                VALIDACIÓN DE INTEGRACIÓN DEL COMITÉ
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 pt-4">
                <!-- Plantel Escolar -->
                <div class="space-y-2 text-center border p-4 rounded-xl bg-gray-50">
                    <p class="font-bold text-gray-900 uppercase">PLANTEL ESCOLAR</p>
                    <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-16 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                        <canvas id="canvas-dir" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                        <span id="placeholder-dir" class="text-[8px] text-gray-400 pointer-events-none absolute print:hidden">Firma Director(a)</span>
                    </div>
                    <button type="button" onclick="limpiarCanvas('canvas-dir', 'placeholder-dir')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar firma</button>
                    <input type="text" placeholder="NOMBRE, CARGO Y FIRMA" class="w-full border-b border-gray-400 py-1 bg-transparent text-center font-semibold focus:outline-none text-[9.5px]">
                    <div class="h-12 border border-dashed border-gray-400 rounded flex items-center justify-center text-[8px] text-gray-500 font-bold">
                        SELLO
                    </div>
                </div>

                <!-- SMDIF -->
                <div class="space-y-2 text-center border p-4 rounded-xl bg-gray-50">
                    <p class="font-bold text-gray-900 uppercase">SMDIF</p>
                    <div class="border-b-2 border-dashed border-amber-500 w-4/5 mx-auto bg-white rounded h-16 flex items-center justify-center relative overflow-hidden print:border-b-2 print:border-black print:bg-transparent">
                        <canvas id="canvas-dif" class="w-full h-full cursor-crosshair touch-none absolute inset-0"></canvas>
                        <span id="placeholder-dif" class="text-[8px] text-gray-400 pointer-events-none absolute print:hidden">Firma Validación DIF</span>
                    </div>
                    <button type="button" onclick="limpiarCanvas('canvas-dif', 'placeholder-dif')" class="text-[8px] text-red-500 hover:underline print:hidden">Limpiar firma</button>
                    <input type="text" placeholder="NOMBRE, CARGO Y FIRMA" class="w-full border-b border-gray-400 py-1 bg-transparent text-center font-semibold focus:outline-none text-[9.5px]">
                    <div class="h-12 border border-dashed border-gray-400 rounded flex items-center justify-center text-[8px] text-gray-500 font-bold">
                        SELLO
                    </div>
                </div>
            </div>

            <!-- Notas al pie oficiales del PDF -->
            <div class="text-[8px] text-gray-700 space-y-1 pt-3 border-t border-gray-300 font-medium">
                <p><strong>NOTA:</strong> EL NÚMERO DE VOCALES PUEDE VARIAR, DEPENDIENDO DE LA MATRÍCULA DEL PLANTEL ESCOLAR, EN CASO DE SER NECESARIO, SE ENLISTARÁN EN UNA HOJA, MISMA QUE SE ANEXARÁ AL PRESENTE FORMATO.</p>
                <p>SE DEBERÁ ANEXAR AL PRESENTE FORMATO COPIAS DE IDENTIFICACIONES OFICIALES CON DIRECCIÓN DE CADA MIEMBRO DEL COMITÉ.</p>
                <p>PARA AMPLIACIÓN SOBRE EL TEMA SE PUEDE INGRESAR A LA PÁGINA OFICIAL DE GOBIERNO DEL ESTADO DE MÉXICO Y CONSULTAR GACETA DE GOBIERNO EN SU VERSIÓN ACTUALIZADA.</p>
            </div>

            <div class="text-right text-[8px] text-gray-500 font-semibold">Página 4 de 4</div>
        </div>

    </div>

</div>

<!-- CSS para Impresión Limpia y Forzar Orientación Vertical -->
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
        for(let i = 0; i < 6; i++) {
            inicializarCanvas('canvas-com-' + i, 'placeholder-com-' + i);
        }
        inicializarCanvas('canvas-dir', 'placeholder-dir');
        inicializarCanvas('canvas-dif', 'placeholder-dif');
    });
</script>
@endsection