<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QueueVision - Pedir turno</title>
<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
<link rel="stylesheet" href="{{ asset('css/turnos.css') }}">
</head>
<body>
<div class="caja">
    <a href="#" class="volver" id="volver"><i class="fa-solid fa-arrow-left"></i> Volver al dashboard</a>

    <div id="vistaFormulario">
        <h1>Pedir turno</h1>
        <p class="sub">Reserva tu lugar en la fila sin esperar de pie.</p>

        <div class="lugar">
            <i class="fa-solid fa-store icono" id="iconoLugar"></i>
            <div>
                <h2 id="nombreLugar">Lugar</h2>
                <p id="tipoLugar">—</p>
                <span class="estado" id="estadoLugar"></span>
            </div>
        </div>

        <div class="aviso" id="aviso">
            <i class="fa-solid fa-triangle-exclamation"></i>
            Este lugar tiene mucha afluencia en este momento y no está recibiendo turnos. Intenta más tarde.
        </div>

        <form id="formTurno">
            <label for="nombre">Nombre</label>
            <input type="text" id="nombre" value="David Santos" required>

            <label for="personas">Número de personas</label>
            <select id="personas">
                <option>1</option><option>2</option><option>3</option>
                <option>4</option><option>5</option><option>6</option>
            </select>

            <button type="submit" class="principal" id="btnConfirmar">
                <i class="fa-solid fa-ticket"></i> Confirmar turno
            </button>
        </form>
    </div>

    <div class="confirmacion" id="vistaConfirmacion">
        <div class="check"><i class="fa-solid fa-circle-check"></i></div>
        <h1>¡Turno solicitado!</h1>
        <div class="turno" id="numeroTurno">A-00</div>
        <p id="resumenTurno"></p>
        <p>Te avisaremos cuando se acerque tu turno.</p>
        <button type="button" class="principal" id="btnInicio">Volver al inicio</button>
    </div>
</div>

<script>
    // Dashboard del cliente (el mismo al que lleva el login), abierto en la sección Inicio
    const PAGINA_DASHBOARD = "/HTML/Dashboardcliente.html#inicio";

    const params = new URLSearchParams(window.location.search);
    const lugar  = params.get("lugar")  || "Lugar";
    const tipo   = params.get("tipo")   || "";
    const espera = params.get("espera") || "";
    const estado = (params.get("estado") || "verde").toLowerCase(); // verde | amarillo | rojo

    document.getElementById("nombreLugar").textContent = lugar;
    document.getElementById("tipoLugar").textContent = tipo;
    document.getElementById("volver").href = PAGINA_DASHBOARD;

    const textos = { verde: "Poca afluencia", amarillo: "Afluencia media", rojo: "Mucha afluencia" };
    const est = document.getElementById("estadoLugar");
    est.className = "estado " + (textos[estado] ? estado : "verde");
    est.textContent = (textos[estado] || textos.verde) + (espera ? " · " + espera : "");
    if (estado === "rojo") {
        document.getElementById("aviso").style.display = "block";
        document.getElementById("btnConfirmar").disabled = true;
        document.querySelectorAll("#formTurno input, #formTurno select").forEach(el => el.disabled = true);
    }

    document.getElementById("formTurno").addEventListener("submit", function (e) {
        e.preventDefault();
        if (estado === "rojo") return;

        const numero = "A-" + String(Math.floor(Math.random() * 90) + 10);
        const personas = document.getElementById("personas").value;
        document.getElementById("numeroTurno").textContent = numero;
        document.getElementById("resumenTurno").textContent =
            lugar + " · " + personas + (personas === "1" ? " persona" : " personas");

        document.getElementById("vistaFormulario").style.display = "none";
        document.getElementById("vistaConfirmacion").style.display = "block";
    });
    document.getElementById("btnInicio").addEventListener("click", function () {
        window.location.replace(PAGINA_DASHBOARD);
    });
</script>
  <script src="{{ asset('js/turnos.js') }}"></script>
</body>
</html>