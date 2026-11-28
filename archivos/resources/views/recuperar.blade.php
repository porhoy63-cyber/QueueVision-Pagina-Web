<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport"
      content="width=device-width, initial-scale=1.0">
<title>QueueVision - Recuperar contraseña</title>
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-"
    crossorigin="anonymous">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/recuperar.css') }}">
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
            Recupera el acceso a tu cuenta de QueueVision
            y continúa consultando el estado de las filas
            en restaurantes y almacenes cercanos.
        </p>
    </div>
</section>
<section class="panel-derecho">
    <div class="tarjeta-login">
        <div class="logo-login">
            <div class="logo-icono pequeño">
                <i class="fa-solid fa-key"></i>
            </div>
            <div class="logo-texto">
                <span class="queue">Queue</span><span class="vision">Vision</span>
            </div>
        </div>
        <h1>
            ¿Olvidaste tu contraseña?
        </h1>
        <p class="subtitulo">
            Ingresa tu número de documento o correo
            electrónico para iniciar el proceso de
            recuperación de tu cuenta.
        </p>
        <form id="formRecuperar">
            <div class="campo">
                <label for="datoRecuperacion">
                    Número de documento o correo electrónico
                </label>
                <div class="input-container">
                    <i class="fa-regular fa-user"></i>
                    <input
                        type="text"
                        id="datoRecuperacion"
                        placeholder="Documento o correo electrónico"
                    >
                </div>
            </div>
            <div id="mensajeRecuperacion"></div>
            <button
                type="submit"
                class="btn-login"
            >
                Recuperar contraseña
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </form>
        <div class="separador">
            <span></span>
            <p>¿Recordaste tu contraseña?</p>
            <span></span>
        </div>
        <a
            href="/HTML/paginaintro.html"
            class="btn-registro"
        >
            <i class="fa-solid fa-arrow-left"></i>
            Volver al inicio de sesión
        </a>
    </div>
</section>
</main>
  <script src="{{ asset('js/recuperar.js') }}"></script>
</body>
</html>