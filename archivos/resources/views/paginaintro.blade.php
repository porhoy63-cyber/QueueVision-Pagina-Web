<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QueueVision - Iniciar sesión</title>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          crossorigin="anonymous"
          integrity="">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <main class="contenedor">
        <section class="panel-izquierdo">
            <div class="contenido-izquierdo">
                <div class="logo">
                    <div class="logo-icono">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="logo-texto">
                        <span class="queue">Queue</span><span class="vision">Vision</span>
                    </div>
                </div>
                <p class="eslogan">
                    Tu tiempo, mejor invertido
                </p>
                <p class="descripcion">
                    Consulta el estado de las filas en restaurantes
                    y almacenes de cadena cercanos. Encuentra
                    la mejor opción, siempre.
                </p>
                <div class="caracteristicas">
                    <div class="caracteristica">
                        <i class="fa-solid fa-utensils"></i>
                        <span>Restaurantes<br>cercanos</span>
                    </div>
                    <div class="caracteristica">
                        <i class="fa-solid fa-store"></i>
                        <span>Almacenes de<br>cadena</span>
                    </div>
                    <div class="caracteristica">
                        <i class="fa-regular fa-clock"></i>
                        <span>Estado de filas<br>en tiempo real</span>
                    </div>
                    <div class="caracteristica">
                        <i class="fa-solid fa-location-dot"></i>
                        <span>Sugerencias<br>alternativas</span>
                    </div>
                </div>
                <div class="ilustracion">
                    <div class="circulo-fondo"></div>
                    <div class="telefono">
                        <div class="pantalla">
                            <div class="barra-movil">
                                <span>9:41</span>
                                <div>
                                    <i class="fa-solid fa-signal"></i>
                                    <i class="fa-solid fa-wifi"></i>
                                    <i class="fa-solid fa-battery-full"></i>
                                </div>
                            </div>
                            <div class="mini-logo">
                                <i class="fa-solid fa-location-dot"></i>
                                <b>Queue<span>Vision</span></b>
                            </div>
                            <div class="buscador">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                Restaurantes y almacenes cercanos
                            </div>
                            <div class="mapa">
                                <i class="fa-solid fa-location-dot marcador m1"></i>
                                <i class="fa-solid fa-location-dot marcador m2"></i>
                                <i class="fa-solid fa-location-dot marcador m3"></i>
                                <i class="fa-solid fa-location-dot marcador m4"></i>
                                <div class="marcador-central">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                            </div>
                            <div class="lugares">
                                <div class="lugar">
                                    <div class="lugar-icono">
                                        <i class="fa-solid fa-utensils"></i>
                                    </div>
                                    <div>
                                        <strong>Burger House</strong>
                                        <small class="rojo">En fila</small>
                                        <small>15 min aprox.</small>
                                    </div>
                                    <i class="fa-solid fa-chevron-right"></i>
                                </div>
                                <div class="lugar">
                                    <div class="lugar-icono">
                                        <i class="fa-solid fa-pizza-slice"></i>
                                    </div>
                                    <div>
                                        <strong>Pizza Planet</strong>
                                        <small class="verde">Poca afluencia</small>
                                        <small>5 min aprox.</small>
                                    </div>
                                    <i class="fa-solid fa-chevron-right"></i>
                                </div>
                                <div class="lugar">
                                    <div class="lugar-icono">
                                        <i class="fa-solid fa-store"></i>
                                    </div>
                                    <div>
                                        <strong>Éxito</strong>
                                        <small class="rojo">En fila</small>
                                        <small>20 min aprox.</small>
                                    </div>
                                    <i class="fa-solid fa-chevron-right"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mensaje-flotante">
                        <i class="fa-solid fa-location-dot"></i>
                        <strong>Encuentra el lugar<br>ideal, sin esperar<br>innecesariamente.</strong>
                    </div>
                </div>
            </div>
        </section>
        <section class="panel-derecho">
            <div class="tarjeta-login">
                <div class="logo-login">
                    <div class="logo-icono pequeño">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="logo-texto">
                        <span class="queue">Queue</span><span class="vision">Vision</span>
                    </div>
                </div>
                <h1>Inicia sesión en tu cuenta</h1>
                <p class="subtitulo">
                    Accede a toda la información de tus lugares favoritos
                    y no pierdas tiempo en filas.
                </p>
                <form id="formLogin">
                    <div class="campo">
                        <label for="documento">
                            Número de documento
                        </label>
                        <div class="input-container">
                            <i class="fa-regular fa-user"></i>
                            <input
                                type="text"
                                id="documento"
                                name="documento"
                                placeholder="Ingresa tu número de documento"
                                autocomplete="username"
                            >
                        </div>
                    </div>
                    <div class="campo">
                        <label for="password">
                            Contraseña
                        </label>
                        <div class="input-container">
                            <i class="fa-solid fa-lock"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Ingresa tu contraseña"
                                autocomplete="current-password"
                            >
                            <button
                                type="button"
                                class="mostrar-password"
                                onclick="mostrarPassword()">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <fieldset class="campo opciones-rol-campo">
                        <legend>Entrar como</legend>
                        <div class="opciones-rol">
                            <label class="rol">
                                <input type="radio" name="rol" value="cliente" checked>
                                <i class="fa-regular fa-user" aria-hidden="true"></i>
                                <span>Cliente</span>
                            </label>
                            <label class="rol">
                                <input type="radio" name="rol" value="local">
                                <i class="fa-solid fa-store" aria-hidden="true"></i>
                                <span>Gerente</span>
                            </label>
                            <label class="rol">
                                <input type="radio" name="rol" value="administrador">
                                <i class="fa-solid fa-shield-halved" aria-hidden="true"></i>
                                <span>Administrador</span>
                            </label>
                        </div>
                    </fieldset>

                    <div class="recuperar">
                        <a href="/HTML/recuperar.html">
                            ¿Olvidó su contraseña?
                        </a>
                    </div>
                    <button type="submit" class="btn-login">
                        Iniciar sesión
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
                <div class="separador">
                    <span></span>
                    <p>¿No tienes una cuenta?</p>
                    <span></span>
                </div>
                <a href="{{ url('/registros') }}" class="btn-registro">
                    <i class="fa-regular fa-user"></i>
                    Registrarse
                </a>
            </div>
        </section>
    </main>
    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>