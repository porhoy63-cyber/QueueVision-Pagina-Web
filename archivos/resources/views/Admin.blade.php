<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QueueVision - Panel de administración</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="" crossorigin="anonymous">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/Admin.css') }}">
</head>
<body>

<div class="dashboard">
    <aside class="sidebar">
        <div class="logo-dashboard">
            <div class="logo-circulo"><i class="fa-solid fa-location-dot"></i></div>
            <span>Queue<span>Vision</span></span>
        </div>
        <span class="rol-etiqueta">Administración</span>
        <nav>
            <a href="#resumen" class="menu-item activo"><i class="fa-solid fa-gauge-high"></i> Resumen</a>
            <a href="#establecimientos" class="menu-item"><i class="fa-solid fa-store"></i> Establecimientos</a>
            <a href="#filas" class="menu-item"><i class="fa-solid fa-people-line"></i> Filas en vivo</a>
            <a href="#usuarios" class="menu-item"><i class="fa-solid fa-users"></i> Usuarios</a>
            <a href="#reportes" class="menu-item"><i class="fa-solid fa-chart-line"></i> Reportes</a>
            <a href="#configuracion" class="menu-item"><i class="fa-solid fa-gear"></i> Configuración</a>
        </nav>
<button type="button" class="cerrar-sesion" id="cerrarSesion">
    <i class="fa-solid fa-right-from-bracket"></i> Cerrar sesión
</button>
<div class="mensaje-sidebar">
    <p class="mensaje-titulo">¡Tu tiempo vale más que una fila!</p>
    <p>Elegir QueueVision es elegir rapidez, comodidad y decisiones inteligentes. Consulta las filas en tiempo real, solicita tus turnos y disfruta de una experiencia más ágil en restaurantes y supermercados.</p>
    <p class="mensaje-cierre">QueueVision: menos espera, más tiempo para ti. 💜</p>
</div>
    </aside>
    <main class="contenido-dashboard">
        <header class="header-dashboard">
            <div>
                <h1 id="tituloPagina">Resumen general</h1>
                <p id="descripcionPagina">Así están las filas de tus establecimientos ahora mismo.</p>
            </div>
            <div class="usuario-header">
                <div class="avatar">L</div>
                <div>
                    <strong>Laura Gómez</strong>
                    <small>Administradora</small>
                </div>
            </div>
        </header>
        <section id="resumen" class="pagina activa-pagina">
            <div class="kpis" id="kpis"></div>

            <div class="grid-2">
                <div class="panel">
                    <div class="panel-titulo"><h2>Afluencia por hora</h2><span>Hoy</span></div>
                    <div class="barras" id="graficaHoras"></div>
                </div>
                <div class="panel">
                    <div class="panel-titulo"><h2>Estado de las filas</h2><span id="totalActivos"></span></div>
                    <div id="distribucion"></div>
                </div>
            </div>
            <div class="grid-2">
                <div class="panel">
                    <div class="panel-titulo"><h2>Alertas</h2></div>
                    <ul class="alertas" id="alertas"></ul>
                </div>
                <div class="panel">
                    <div class="panel-titulo"><h2>Más ocupados</h2><a href="#filas">Ver filas</a></div>
                    <div id="topLugares"></div>
                </div>
            </div>
        </section>
        <section id="establecimientos" class="pagina">
            <div class="barra-herramientas">
                <div class="busqueda">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="buscadorLugares" aria-label="Buscar establecimientos por nombre o dirección" placeholder="Buscar por nombre o dirección">
                </div>
                <select id="filtroTipo" aria-label="Filtrar por tipo">
                    <option value="">Todos los tipos</option>
                    <option>Restaurante</option>
                    <option>Almacén de cadena</option>
                    <option>Otro</option>
                </select>
                <select id="filtroEstado" aria-label="Filtrar por estado">
                    <option value="">Todos los estados</option>
                    <option value="lleno">Lleno</option>
                    <option value="moderado">Moderado</option>
                    <option value="vacio">Vacío</option>
                    <option value="inactivo">Inactivo</option>
                </select>
                <button type="button" class="boton-principal" id="btnNuevoLugar">
                    <i class="fa-solid fa-plus"></i> Nuevo establecimiento
                </button>
            </div>
            <div class="tabla-caja">
                <table>
                    <thead>
                        <tr>
                            <th>Establecimiento</th><th>Tipo</th><th>Fila</th><th>Estado</th>
                            <th>Espera</th><th>Activo</th><th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tablaLugares"></tbody>
                </table>
            </div>
        </section>
        <section id="filas" class="pagina">
            <div class="barra-herramientas">
                <span class="en-vivo" id="indicadorVivo"><i class="fa-solid fa-circle"></i> En vivo</span>
                <small id="ultimaActualizacion" class="suave"></small>
                <button type="button" class="boton-secundario" id="btnPausar">
                    <i class="fa-solid fa-pause"></i> Pausar
                </button>
            </div>
            <div class="grid-filas" id="filasEnVivo"></div>
        </section>
        <section id="usuarios" class="pagina">
            <div class="barra-herramientas">
                <div class="busqueda">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="buscadorUsuarios" aria-label="Buscar por nombre o correo" placeholder="Buscar por nombre o correo">
                </div>
            </div>
            <div class="tabla-caja">
                <table>
                    <thead>
                        <tr><th>Usuario</th><th>Tipo</th><th>Registro</th><th>Estado</th><th>Acciones</th></tr>
                    </thead>
                    <tbody id="tablaUsuarios"></tbody>
                </table>
            </div>
        </section>
        <section id="reportes" class="pagina">
            <div class="barra-herramientas">
                <span class="suave">Datos de ejemplo de la última semana.</span>
                <button type="button" class="boton-principal" id="btnExportar">
                    <i class="fa-solid fa-download"></i> Exportar CSV
                </button>
            </div>
            <div class="grid-2">
                <div class="panel">
                    <div class="panel-titulo"><h2>Visitas por día</h2><span>Últimos 7 días</span></div>
                    <div class="barras" id="graficaSemana"></div>
                </div>
                <div class="panel">
                    <div class="panel-titulo"><h2>Espera actual</h2><span>Minutos</span></div>
                    <div id="graficaEspera"></div>
                </div>
            </div>
        </section>
        <section id="configuracion" class="pagina">
            <div class="configuracion-lista">
                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-bell"></i></div>
                    <div>
                        <h3>Alertas de fila llena</h3>
                        <p>Mostrar avisos cuando un establecimiento supere el umbral de "Lleno".</p>
                    </div>
                    <label class="switch"><input type="checkbox" id="cfgAlertas" checked aria-label="Alertas"><span></span></label>
                </div>
                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-moon"></i></div>
                    <div>
                        <h3>Modo oscuro</h3>
                        <p>Cambiar la apariencia del panel.</p>
                    </div>
                    <label class="switch"><input type="checkbox" id="modoOscuro" aria-label="Modo oscuro"><span></span></label>
                </div>
                <div class="configuracion-item columna">
                    <div class="fila-config">
                        <div class="config-icono"><i class="fa-solid fa-sliders"></i></div>
                        <div>
                            <h3>Umbrales de ocupación</h3>
                            <p>Define a partir de qué porcentaje una fila se considera moderada o llena.</p>
                        </div>
                    </div>
                    <div class="umbrales">
                        <label>Moderado desde (%)
                            <input type="number" id="umbralModerado" min="1" max="98" value="35">
                        </label>
                        <label>Lleno desde (%)
                            <input type="number" id="umbralLleno" min="2" max="100" value="70">
                        </label>
                    </div>
                    <small class="suave" id="mensajeUmbral"></small>
                </div>
                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-circle-info"></i></div>
                    <div>
                        <h3>Información de QueueVision</h3>
                        <p>Panel de administración · Versión 1.0</p>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>
<dialog class="modal" id="modalLugar" aria-labelledby="tituloFormulario">
    <div class="modal-caja">
        <button type="button" class="modal-cerrar" data-cerrar aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
        <h3 id="tituloFormulario">Nuevo establecimiento</h3>

        <form id="formLugar" novalidate>
            <input type="hidden" id="lugarId">

            <label>Nombre
                <input type="text" id="lugarNombre" required maxlength="40">
            </label>
            <label>Dirección
                <input type="text" id="lugarDireccion" maxlength="60">
            </label>

            <div class="fila-form">
                <label>Tipo
                    <select id="lugarTipo">
                        <option>Restaurante</option>
                        <option>Almacén de cadena</option>
                        <option>Otro</option>
                    </select>
                </label>
                <label>Horario
                    <input type="text" id="lugarHorario" placeholder="11:00 - 22:00" maxlength="20">
                </label>
            </div>

            <div class="fila-form">
                <label>Capacidad de fila (personas)
                    <input type="number" id="lugarCapacidad" min="1" max="500" value="10">
                </label>
                <label>Minutos por persona
                    <input type="number" id="lugarMinutos" min="0.5" max="30" step="0.25" value="2">
                </label>
            </div>

            <p class="error-form" id="errorForm" role="alert"></p>

            <div class="acciones-form">
                <button type="button" class="boton-secundario" data-cerrar>Cancelar</button>
                <button type="submit" class="boton-principal">Guardar</button>
            </div>
        </form>
    </div>
</dialog>
<output class="toast" id="toast" aria-live="polite"></output>
<script>
    const PAGINA_PRINCIPAL = "/HTML/paginaintro.html";

    document.getElementById("cerrarSesion").addEventListener("click", function (e) {
        e.stopImmediatePropagation();
        window.location.href = PAGINA_PRINCIPAL;
    }, true);

    const modalLugar = document.getElementById("modalLugar");

    document.getElementById("btnNuevoLugar").addEventListener("click", function () {
        if (!modalLugar.open) {
            modalLugar.showModal();
        }
    });

    modalLugar.querySelectorAll("[data-cerrar]").forEach(function (boton) {
        boton.addEventListener("click", function () {
            modalLugar.close();
        });
    });

    modalLugar.addEventListener("click", function (evento) {
        if (evento.target === modalLugar) {
            modalLugar.close();
        }
    });
</script>
  <script src="{{ asset('js/Admin.js') }}"></script>
</body>
</html>