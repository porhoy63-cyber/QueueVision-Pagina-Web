<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QueueVision - Panel del local</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta8BfV8V3N3JvQ0M3Y5K5U5K5U5K5U5K5U5K5U5K5U5K5A==" crossorigin="anonymous">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/local.css') }}">
</head>
<body>

<div class="dashboard">
    <aside class="sidebar">
        <div class="logo-dashboard">
            <div class="logo-circulo"><i class="fa-solid fa-location-dot"></i></div>
            <span>Queue<span>Vision</span></span>
        </div>
        <span class="rol-etiqueta">Local · Franquicia</span>

        <nav>
            <a href="#resumen" class="menu-item activo"><i class="fa-solid fa-gauge-high"></i> Resumen</a>
            <a href="#fila" class="menu-item"><i class="fa-solid fa-people-line"></i> Fila actual</a>
            <a href="#sedes" class="menu-item"><i class="fa-solid fa-code-branch"></i> Sedes</a>
            <a href="#perfil" class="menu-item"><i class="fa-solid fa-store"></i> Mi establecimiento</a>
            <a href="#estadisticas" class="menu-item"><i class="fa-solid fa-chart-line"></i> Estadísticas</a>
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
                <h1 id="tituloPagina">Resumen de la sede</h1>
                <p id="descripcionPagina">Mira cómo va la fila de tu sede en este momento.</p>
            </div>
            <div class="cabecera-derecha">
                <label class="selector-sede">Sede
                    <select id="selectorSede" aria-label="Sede seleccionada"></select>
                </label>
                <div class="usuario-header">
                    <div class="avatar" id="avatarLocal">É</div>
                    <div>
                        <strong id="nombreLocal">Éxito</strong>
                        <small>Gerente · Andrés Ruiz</small>
                    </div>
                </div>
            </div>
        </header>
        <section id="resumen" class="pagina activa-pagina">
            <div class="estado-sede" id="estadoSede"></div>
            <div class="kpis" id="kpis"></div>

            <div class="grid-2">
                <div class="panel">
                    <div class="panel-titulo"><h2>Ocupación ahora</h2><span>Según la capacidad de la fila</span></div>
                    <div id="ocupacion"></div>
                </div>
                <div class="panel">
                    <div class="panel-titulo"><h2>Clientes atendidos por hora</h2><span>Hoy</span></div>
                    <div class="barras" id="graficaHoras"></div>
                </div>
            </div>

            <div class="grid-2">
                <div class="panel">
                    <div class="panel-titulo"><h2>Siguientes en la fila</h2><a href="#fila">Ir a la fila</a></div>
                    <ul class="lista-turnos" id="siguientes"></ul>
                </div>
                <div class="panel">
                    <div class="panel-titulo"><h2>Avisar a los clientes</h2><span>Solo clientes de la app</span></div>
                    <form id="formAviso" class="formulario" novalidate>
                        <label for="textoAviso">Mensaje del aviso</label>
                        <textarea id="textoAviso" rows="3" maxlength="140" placeholder="Ej: Abrimos dos cajas más, la fila avanzará más rápido."></textarea>
                        <button type="submit" class="boton-principal"><i class="fa-solid fa-paper-plane"></i> Enviar aviso</button>
                    </form>
                    <ul class="lista-avisos" id="historialAvisos"></ul>
                </div>
            </div>
        </section>
        <section id="fila" class="pagina">
            <div class="barra-herramientas">
                <button type="button" class="boton-principal" id="btnLlamar"><i class="fa-solid fa-bullhorn"></i> Llamar siguiente</button>
                <button type="button" class="boton-secundario" id="btnAgregar"><i class="fa-solid fa-user-plus"></i> Agregar a la fila</button>

                <div class="cajas-control">
                    <span>Cajas abiertas</span>
                    <button type="button" class="btn-icono" id="btnMenosCaja" aria-label="Cerrar una caja"><i class="fa-solid fa-minus"></i></button>
                    <strong id="numCajas">0</strong>
                    <button type="button" class="btn-icono" id="btnMasCaja" aria-label="Abrir una caja"><i class="fa-solid fa-plus"></i></button>
                </div>
            </div>

            <div id="turnoLlamado"></div>

            <div class="tabla-caja">
                <table>
                    <thead>
                        <tr><th>Turno</th><th>Cliente</th><th>Origen</th><th>Lleva esperando</th><th>Le faltan</th><th>Acciones</th></tr>
                    </thead>
                    <tbody id="tablaFila"></tbody>
                </table>
            </div>
        </section>
        <section id="sedes" class="pagina">
            <div class="barra-herramientas">
                <span class="suave" id="resumenSedes"></span>
                <button type="button" class="boton-principal" id="btnNuevaSede" style="margin-left:auto">
                    <i class="fa-solid fa-plus"></i> Nueva sede
                </button>
            </div>
            <div class="grid-filas" id="gridSedes"></div>
        </section>
        <section id="perfil" class="pagina">
            <div class="perfil-grid">
                <div class="panel">
                    <div class="panel-titulo"><h2>Información que ven los clientes</h2></div>

                    <form id="formPerfil" class="formulario" novalidate>
                        <label>Nombre
                            <input type="text" id="perfilNombre" maxlength="40">
                        </label>
                        <div class="fila-form">
                            <label>Tipo
                                <select id="perfilTipo">
                                    <option>Restaurante</option>
                                    <option>Almacén de cadena</option>
                                    <option>Otro</option>
                                </select>
                            </label>
                            <label>Horario
                                <input type="text" id="perfilHorario" maxlength="30" placeholder="08:00 - 21:00">
                            </label>
                        </div>
                        <label>Descripción
                            <textarea id="perfilDescripcion" rows="4" maxlength="300"></textarea>
                        </label>
                        <div class="fila-form">
                            <label>Teléfono
                                <input type="text" id="perfilTelefono" maxlength="20">
                            </label>
                            <label>Destacados (separados por coma)
                                <input type="text" id="perfilDestacados" maxlength="120">
                            </label>
                        </div>

                        <fieldset>
                            <legend>Lo que ofrece</legend>
                            <div class="chips-servicios" id="listaServicios"></div>
                        </fieldset>

                        <p class="error-form" id="errorPerfil" role="alert"></p>
                        <div class="acciones-form">
                            <button type="submit" class="boton-principal"><i class="fa-solid fa-floppy-disk"></i> Guardar cambios</button>
                        </div>
                    </form>
                </div>

                <div class="panel">
                    <div class="panel-titulo"><h2>Así lo ven los clientes</h2><span>Vista previa</span></div>
                    <div class="vista-previa" id="vistaPrevia"></div>
                </div>
            </div>
        </section>
        <section id="estadisticas" class="pagina">
            <div class="barra-herramientas">
                <span class="suave" id="subtituloStats"></span>
                <button type="button" class="boton-principal" id="btnExportar" style="margin-left:auto">
                    <i class="fa-solid fa-download"></i> Exportar CSV
                </button>
            </div>

            <div class="grid-2">
                <div class="panel">
                    <div class="panel-titulo"><h2>Visitas por día</h2><span>Últimos 7 días</span></div>
                    <div class="barras" id="graficaSemana"></div>
                </div>
                <div class="panel">
                    <div class="panel-titulo"><h2>Espera promedio por hora</h2><span>Minutos</span></div>
                    <div class="barras" id="graficaEsperaHoras"></div>
                </div>
            </div>

            <div class="grid-2">
                <div class="panel">
                    <div class="panel-titulo"><h2>Comparativo de sedes</h2><span>Espera actual</span></div>
                    <div id="comparativo"></div>
                </div>
                <div class="panel">
                    <div class="panel-titulo"><h2>Resultado de los turnos</h2><span>Hoy, sede seleccionada</span></div>
                    <div id="resultadoTurnos"></div>
                </div>
            </div>
        </section>
        <section id="configuracion" class="pagina">
            <div class="configuracion-lista">

                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-bell"></i></div>
                    <div>
                        <h3>Avisar de nuevos turnos</h3>
                        <p>Mostrar una notificación cuando un cliente se una desde la app.</p>
                    </div>
                    <label class="switch"><input type="checkbox" id="cfgLlegadas" checked aria-label="Avisar de nuevos turnos"><span></span></label>
                </div>

                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                    <div>
                        <h3>Simular llegadas (demo)</h3>
                        <p>Agrega clientes de ejemplo a las filas cada pocos segundos.</p>
                    </div>
                    <label class="switch"><input type="checkbox" id="cfgSimulacion" checked aria-label="Simular llegadas"><span></span></label>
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
                            <p>Define cuándo la fila se muestra como moderada o llena a tus clientes.</p>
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
                        <p>Panel del local · Versión 1.0</p>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>
<dialog class="modal" id="modalSede" aria-hidden="true" aria-labelledby="tituloSede">
    <div class="modal-caja">
        <button type="button" class="modal-cerrar" data-cerrar aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
        <h3 id="tituloSede">Nueva sede</h3>

        <form id="formSede" class="formulario" novalidate>
            <input type="hidden" id="sedeIdForm">
            <label>Nombre de la sede
                <input type="text" id="sedeNombre" maxlength="40" placeholder="Ej: Éxito Calle 100">
            </label>
            <label>Dirección
                <input type="text" id="sedeDireccion" maxlength="60">
            </label>
            <div class="fila-form">
                <label>Capacidad de fila (personas)
                    <input type="number" id="sedeCapacidad" min="1" max="500" value="20">
                </label>
                <label>Minutos por persona (por caja)
                    <input type="number" id="sedeMinutos" min="0.5" max="30" step="0.25" value="3">
                </label>
            </div>
            <label>Cajas abiertas
                <input type="number" id="sedeCajas" min="1" max="12" value="2">
            </label>
            <p class="error-form" id="errorSede" role="alert"></p>
            <div class="acciones-form">
                <button type="button" class="boton-secundario" data-cerrar>Cancelar</button>
                <button type="submit" class="boton-principal">Guardar</button>
            </div>
        </form>
    </div>
</dialog>
<dialog class="modal" id="modalCliente" aria-hidden="true" aria-labelledby="tituloCliente">
    <div class="modal-caja">
        <button type="button" class="modal-cerrar" data-cerrar aria-label="Cerrar"><i class="fa-solid fa-xmark"></i></button>
        <h3 id="tituloCliente">Agregar cliente a la fila</h3>

        <form id="formCliente" class="formulario" novalidate>
            <label>Nombre del cliente (opcional)
                <input type="text" id="clienteNombre" maxlength="30" placeholder="Ej: Camila R.">
            </label>
            <p class="suave" style="font-size:13px">Se le asignará el siguiente turno disponible como cliente presencial.</p>
            <p class="error-form" id="errorCliente" role="alert"></p>
            <div class="acciones-form">
                <button type="button" class="boton-secundario" data-cerrar>Cancelar</button>
                <button type="submit" class="boton-principal">Agregar</button>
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
</script>
  <script src="{{ asset('js/local.js') }}"></script>
</body>
</html>