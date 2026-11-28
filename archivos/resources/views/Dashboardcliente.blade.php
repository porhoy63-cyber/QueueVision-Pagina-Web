<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QueueVision - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<div class="dashboard">
    <aside class="sidebar">
        <div class="logo-dashboard">
            <div class="logo-circulo"><i class="fa-solid fa-location-dot"></i></div>
            <span>Queue<span>Vision</span></span>
        </div>

        <nav>
            <a href="#inicio" class="menu-item activo"><i class="fa-solid fa-house"></i> Inicio</a>
            <a href="#lugares" class="menu-item"><i class="fa-solid fa-location-dot"></i> Lugares cercanos</a>
            <a href="#favoritos" class="menu-item"><i class="fa-solid fa-heart"></i> Favoritos</a>
            <a href="#historial" class="menu-item"><i class="fa-solid fa-clock-rotate-left"></i> Historial</a>
            <a href="#perfil" class="menu-item"><i class="fa-solid fa-user"></i> Mi perfil</a>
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
                <h1 id="tituloPagina">Hola, David 👋</h1>
                <p id="descripcionPagina">Encuentra el lugar ideal sin esperar innecesariamente.</p>
            </div>
            <div class="usuario-header">
                <div class="avatar">D</div>
                <div>
                    <strong>David Santos</strong>
                    <small>Usuario</small>
                </div>
            </div>
        </header>
        <section id="inicio" class="pagina activa-pagina">

            <div class="busqueda-dashboard">
                <i class="fa-solid fa-magnifying-glass"></i>
                <label for="buscador" class="visually-hidden">Buscar restaurantes, almacenes o lugares cercanos</label>
                <input type="text" id="buscador" placeholder="Buscar restaurantes, almacenes o lugares cercanos">
            </div>

            <div class="tarjetas-resumen">
                <div class="resumen">
                    <i class="fa-solid fa-location-dot"></i>
                    <div><strong>12</strong><span>Lugares cercanos</span></div>
                </div>
                <div class="resumen">
                    <i class="fa-solid fa-clock"></i>
                    <div><strong>5 min</strong><span>Menor tiempo de espera</span></div>
                </div>
                <div class="resumen">
                    <i class="fa-solid fa-heart"></i>
                    <div><strong>4</strong><span>Lugares favoritos</span></div>
                </div>
            </div>

            <div class="titulo-seccion">
                <h2>Lugares cercanos</h2>
                <a href="#lugares">Ver todos</a>
            </div>

            <div class="lugares-dashboard">
                <article class="card-lugar">
                    <div class="icono-lugar restaurante"><i class="fa-solid fa-utensils"></i></div>
                    <div class="informacion-lugar">
                        <h3>Burger House</h3>
                        <p>Restaurante · 0.8 km</p>
                        <span class="estado rojo"><i class="fa-solid fa-circle"></i> En fila · 15 min</span>
                    </div>
                    <button type="button" aria-label="Ver Burger House"><i class="fa-solid fa-chevron-right"></i></button>
                </article>

                <article class="card-lugar">
                    <div class="icono-lugar restaurante"><i class="fa-solid fa-pizza-slice"></i></div>
                    <div class="informacion-lugar">
                        <h3>Pizza Planet</h3>
                        <p>Restaurante · 1.2 km</p>
                        <span class="estado verde"><i class="fa-solid fa-circle"></i> Poca afluencia · 5 min</span>
                    </div>
                    <button type="button" aria-label="Ver Pizza Planet"><i class="fa-solid fa-chevron-right"></i></button>
                </article>

                <article class="card-lugar">
                    <div class="icono-lugar almacen"><i class="fa-solid fa-store"></i></div>
                    <div class="informacion-lugar">
                        <h3>Éxito</h3>
                        <p>Almacén de cadena · 1.5 km</p>
                        <span class="estado rojo"><i class="fa-solid fa-circle"></i> En fila · 20 min</span>
                    </div>
                    <button type="button" aria-label="Ver Éxito"><i class="fa-solid fa-chevron-right"></i></button>
                </article>
            </div>

            <div class="perfil">
                <div class="titulo-seccion">
                    <h2>Mi perfil</h2>
                    <a href="#perfil">Editar perfil</a>
                </div>
                <div class="perfil-card">
                    <div class="perfil-avatar">D</div>
                    <div>
                        <h3>David Santos</h3>
                        <p>Usuario QueueVision</p>
                        <p><i class="fa-regular fa-envelope"></i> usuario@correo.com</p>
                    </div>
                </div>
            </div>
        </section>
        <section id="lugares" class="pagina">
            <div class="titulo-pagina">
                <h2>Lugares cercanos</h2>
                <p>Encuentra restaurantes y almacenes cerca de ti.</p>
            </div>

            <div class="lista-pagina">
                <article class="lugar-card">
                    <div class="icono-lugar restaurante"><i class="fa-solid fa-utensils"></i></div>
                    <div>
                        <h3>Burger House</h3>
                        <p>Restaurante · 0.8 km</p>
                        <span class="estado rojo"><i class="fa-solid fa-circle"></i> En fila · 15 min</span>
                    </div>
                    <button type="button" class="btn-ver-mas">Ver</button>
                </article>

                <article class="lugar-card">
                    <div class="icono-lugar restaurante"><i class="fa-solid fa-pizza-slice"></i></div>
                    <div>
                        <h3>Pizza Planet</h3>
                        <p>Restaurante · 1.2 km</p>
                        <span class="estado verde"><i class="fa-solid fa-circle"></i> Poca afluencia · 5 min</span>
                    </div>
                    <button type="button" class="btn-ver-mas">Ver</button>
                </article>

                <article class="lugar-card">
                    <div class="icono-lugar almacen"><i class="fa-solid fa-store"></i></div>
                    <div>
                        <h3>Éxito</h3>
                        <p>Almacén de cadena · 1.5 km</p>
                        <span class="estado rojo"><i class="fa-solid fa-circle"></i> En fila · 20 min</span>
                    </div>
                    <button type="button" class="btn-ver-mas">Ver</button>
                </article>
            </div>
        </section>
        <section id="favoritos" class="pagina">
            <div class="titulo-pagina">
                <h2>Favoritos</h2>
                <p>Aquí aparecen los lugares que has guardado.</p>
            </div>

            <div class="lista-pagina">
                <article class="lugar-card">
                    <div class="icono-lugar restaurante"><i class="fa-solid fa-utensils"></i></div>
                    <div>
                        <h3>Burger House</h3>
                        <p>Restaurante · 0.8 km</p>
                        <span class="estado rojo"><i class="fa-solid fa-circle"></i> En fila · 15 min</span>
                    </div>
                    <button type="button" class="btn-favorito activo" aria-label="Quitar de favoritos"><i class="fa-solid fa-heart"></i></button>
                </article>

                <article class="lugar-card">
                    <div class="icono-lugar restaurante"><i class="fa-solid fa-pizza-slice"></i></div>
                    <div>
                        <h3>Pizza Planet</h3>
                        <p>Restaurante · 1.2 km</p>
                        <span class="estado verde"><i class="fa-solid fa-circle"></i> Poca afluencia · 5 min</span>
                    </div>
                    <button type="button" class="btn-favorito activo" aria-label="Quitar de favoritos"><i class="fa-solid fa-heart"></i></button>
                </article>

                <article class="lugar-card">
                    <div class="icono-lugar almacen"><i class="fa-solid fa-store"></i></div>
                    <div>
                        <h3>Éxito</h3>
                        <p>Almacén de cadena · 1.5 km</p>
                        <span class="estado rojo"><i class="fa-solid fa-circle"></i> En fila · 20 min</span>
                    </div>
                    <button type="button" class="btn-favorito activo" aria-label="Quitar de favoritos"><i class="fa-solid fa-heart"></i></button>
                </article>
            </div>
        </section>
        <section id="historial" class="pagina">
            <div class="titulo-pagina">
                <h2>Historial</h2>
                <p>Consulta los lugares que has visitado anteriormente.</p>
            </div>

            <div class="lista-pagina">
                <article class="historial-card">
                    <div class="historial-icono"><i class="fa-solid fa-utensils"></i></div>
                    <div>
                        <h3>Burger House</h3>
                        <p>Visitado hoy · 15 min de espera</p>
                    </div>
                </article>

                <article class="historial-card">
                    <div class="historial-icono"><i class="fa-solid fa-pizza-slice"></i></div>
                    <div>
                        <h3>Pizza Planet</h3>
                        <p>Visitado ayer · 5 min de espera</p>
                    </div>
                </article>

                <article class="historial-card">
                    <div class="historial-icono"><i class="fa-solid fa-store"></i></div>
                    <div>
                        <h3>Éxito</h3>
                        <p>Visitado hace 3 días · 20 min de espera</p>
                    </div>
                </article>
            </div>
        </section>
        <section id="perfil" class="pagina">
            <div class="titulo-pagina">
                <h2>Mi perfil</h2>
                <p>Consulta y administra la información de tu cuenta.</p>
            </div>

            <div class="perfil-completo">
                <div class="perfil-avatar grande">D</div>
                <h2>David Santos</h2>
                <span>Usuario QueueVision</span>

                <div class="datos-perfil">
                    <div><strong>Nombre</strong><p>David Santos</p></div>
                    <div><strong>Correo</strong><p>usuario@correo.com</p></div>
                    <div><strong>Número de documento</strong><p>**********</p></div>
                    <div><strong>Tipo de usuario</strong><p>Usuario</p></div>
                </div>

                <button type="button" class="boton-principal">
                    <i class="fa-solid fa-pen"></i> Editar perfil
                </button>
            </div>
        </section>
        <section id="configuracion" class="pagina">
            <div class="titulo-pagina">
                <h2>Configuración</h2>
                <p>Personaliza tu experiencia en QueueVision.</p>
            </div>

            <div class="configuracion-lista">
                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-bell"></i></div>
                    <div>
                        <h3>Notificaciones</h3>
                        <p>Recibir avisos sobre cambios en las filas.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" checked aria-label="Notificaciones">
                        <span></span>
                    </label>
                </div>

                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-location-crosshairs"></i></div>
                    <div>
                        <h3>Ubicación</h3>
                        <p>Permitir encontrar lugares cercanos.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" checked aria-label="Ubicación">
                        <span></span>
                    </label>
                </div>

                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-moon"></i></div>
                    <div>
                        <h3>Modo oscuro</h3>
                        <p>Cambiar la apariencia de QueueVision.</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" id="modoOscuro" aria-label="Modo oscuro">
                        <span></span>
                    </label>
                </div>

                <div class="configuracion-item">
                    <div class="config-icono"><i class="fa-solid fa-circle-info"></i></div>
                    <div>
                        <h3>Información de QueueVision</h3>
                        <p>Versión del sistema: 1.0</p>
                    </div>
                </div>
            </div>
        </section>

    </main>
</div>
<dialog class="modal" id="modalLugar" aria-hidden="true" aria-labelledby="tituloModal">
    <div class="modal-caja">
        <button type="button" class="modal-cerrar" data-cerrar aria-label="Cerrar">
            <i class="fa-solid fa-xmark"></i>
        </button>
        <div id="contenidoModal"></div>

        <!-- NUEVO -->
        <button type="button" class="boton-principal modal-boton" id="btnPedirTurno">
            <i class="fa-solid fa-ticket"></i> Pedir turno
        </button>
        <small id="notaTurno" class="nota-turno" style="display:none;">
            Este lugar tiene mucha afluencia y no recibe turnos por ahora.
        </small>

        <button type="button" class="boton-principal modal-boton" data-cerrar>Cerrar</button>
    </div>
</dialog>
<script>
    const PAGINA_PRINCIPAL = "/HTML/paginaintro.html";

    document.getElementById("cerrarSesion").addEventListener("click", function (e) {
        e.stopImmediatePropagation();
        window.location.href = PAGINA_PRINCIPAL;
    }, true);
</script>
<script>
(function () {
    const PAGINA_TURNO = "/HTML/turnos.html";
    let lugarActual = null;

    const btnPedirTurno = document.getElementById("btnPedirTurno");
    const notaTurno = document.getElementById("notaTurno");
    const contenidoModal = document.getElementById("contenidoModal");
    document.addEventListener("click", function (e) {
        const tarjeta = e.target.closest(".card-lugar, .lugar-card");
        if (!tarjeta) return;
        if (e.target.closest(".btn-favorito")) return;

        const estadoEl = tarjeta.querySelector(".estado");
        let estado = "verde";
        if (estadoEl && estadoEl.classList.contains("rojo")) estado = "rojo";
        else if (estadoEl && !estadoEl.classList.contains("verde")) estado = "amarillo";

        lugarActual = {
            lugar: tarjeta.querySelector("h3").textContent.trim(),
            tipo: tarjeta.querySelector("p").textContent.trim(),
            espera: estadoEl ? (estadoEl.textContent.match(/\d+\s*min/) || [""])[0] : "",
            estado: estado
        };
    }, true);
    function leerEstadoDelModal() {
        const texto = contenidoModal.textContent.toLowerCase();
        if (texto.trim() === "") return null;

        const m = texto.match(/(\d+)\s*%\s*de\s*ocupaci/);
        if (m) {
            const pct = parseInt(m[1], 10);
            if (pct >= 70) return "rojo";
            if (pct >= 35) return "amarillo";
            return "verde";
        }
        if (/\blleno\b/.test(texto)) return "rojo";
        if (/\bvac[ií]o\b/.test(texto)) return "verde";
        return "amarillo";
    }
    function datosDelTurno() {
        const textoModal = contenidoModal.textContent;
        const encabezado = contenidoModal.querySelector("h1, h2, h3");
        const datos = lugarActual ? Object.assign({}, lugarActual) : { lugar: "", tipo: "", espera: "", estado: "verde" };

        if (!datos.lugar || !textoModal.includes(datos.lugar)) {
            datos.lugar = encabezado ? encabezado.textContent.trim() : datos.lugar;
        }
        const esperaModal = (textoModal.match(/\d+\s*min/) || [""])[0];
        if (esperaModal) datos.espera = esperaModal;

        const estadoModal = leerEstadoDelModal();
        if (estadoModal) datos.estado = estadoModal;
        return datos;
    }
    function actualizarBotonTurno() {
        const bloqueado = datosDelTurno().estado === "rojo";
        btnPedirTurno.disabled = bloqueado;
        notaTurno.style.display = bloqueado ? "block" : "none";
    }
    new MutationObserver(actualizarBotonTurno)
        .observe(contenidoModal, { childList: true, subtree: true, characterData: true });
    document.addEventListener("click", function () { setTimeout(actualizarBotonTurno, 0); });

    // 5) Pedir turno: lleno => no redirige | vacío o moderado => va a pedir-turno.html
    btnPedirTurno.addEventListener("click", function () {
        const datos = datosDelTurno();

        if (datos.estado === "rojo") {
            notaTurno.style.display = "block";
            return;
        }
        window.location.href = PAGINA_TURNO + "?" + new URLSearchParams(datos).toString();
    });
})();
</script>
  <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>