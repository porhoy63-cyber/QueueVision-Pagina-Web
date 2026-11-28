<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QueueVision - Registro</title>
    <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
            integrity="sha512-..."
            crossorigin="anonymous">
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/registro.css') }}">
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
                    <span class="queue">Queue</span>
                    <span class="vision">Vision</span>
                </div>
            </div>
            <p class="eslogan">
                Tu tiempo, mejor invertido
            </p>
            <p class="descripcion">
                Crea tu cuenta en QueueVision y consulta el estado
                de las filas en restaurantes y almacenes cercanos.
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
                    <span>Alternativas<br>cercanas</span>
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
                    <span class="queue">Queue</span>
                    <span class="vision">Vision</span>
                </div>
            </div>
            <h1>Crear una cuenta</h1>
            <p class="subtitulo">
                Regístrate en QueueVision para consultar filas,
                restaurantes y almacenes cercanos.
            </p>
            <form id="formRegistro">
                <div class="fila-formulario">
                    <div class="campo">
                        <label for="tipoDocumento">
                            Tipo de documento
                        </label>
                        <select id="tipoDocumento" required>
                            <option value="">
                                Selecciona
                            </option>
                            <option value="CC">
                                Cédula de ciudadanía
                            </option>
                            <option value="CE">
                                Cédula de extranjería
                            </option>
                            <option value="TI">
                                Tarjeta de identidad
                            </option>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="documento">
                            Número de documento
                        </label>
                        <input
                            type="text"
                            id="documento"
                            placeholder="Ej. 1234567890"
                            required>
                    </div>
                </div>
                <div class="fila-formulario">
                    <div class="campo">
                        <label for="nombre">
                            Nombre
                        </label>
                        <input
                            type="text"
                            id="nombre"
                            placeholder="Tu nombre"
                            required>
                    </div>
                    <div class="campo">
                        <label for="apellido">
                            Apellido
                        </label>
                        <input
                            type="text"
                            id="apellido"
                            placeholder="Tu apellido"
                            required>
                    </div>
                </div>
                <!-- CORREO -->
                <div class="campo">
                    <label for="correo">
                        Correo electrónico
                    </label>
                    <input
                        type="email"
                        id="correo"
                        placeholder="correo@ejemplo.com"
                        required>
                </div>
                <div class="campo">
                    <label for="telefono">
                        Número de teléfono
                    </label>
                    <input
                        type="text"
                        id="telefono"
                        placeholder="Ej. 3001234567"
                        required>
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
                            autocomplete="new-password"
                            required>
                        <button
                            type="button"
                            class="mostrar-password"
                            onclick="mostrarPassword('password', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="campo">
                    <label for="confirmarPassword">
                        Confirmar Contraseña
                    </label>
                    <div class="input-container">
                        <i class="fa-solid fa-lock"></i>
                        <input
                            type="password"
                            id="confirmarPassword"
                            name="confirmarPassword"
                            placeholder="Ingresa tu contraseña"
                            autocomplete="new-password"
                            required>
                        <button
                            type="button"
                            class="mostrar-password"
                            onclick="mostrarPassword('confirmarPassword', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="terminos">
                    <input
                        type="checkbox"
                        id="terminos"
                        required>
                    <label for="terminos">
                        Acepto los términos y condiciones de QueueVision.
                    </label>
                </div>
                <div id="mensajeRegistro"></div>
                <button type="submit" class="btn-login">
                    Crear cuenta
                    <i class="fa-solid fa-user-plus"></i>
                </button>
            </form>
            <div class="separador">
                <span></span>
                <p>¿Ya tienes una cuenta?</p>
                <span></span>
            </div>
            <a href="/HTML/paginaintro.html" class="btn-registro">
                <i class="fa-solid fa-arrow-left"></i>
                Iniciar sesión
            </a>
        </div>
    </section>
</main>
  <script src="{{ asset('js/registros.js') }}"></script>
</body>
</html>