
const PAGINA_DASHBOARD = "/HTML/Dashboardcliente.html#inicio";

const params = new URLSearchParams(window.location.search);
const lugar  = params.get("lugar")  || "Lugar";
const tipo   = params.get("tipo")   || "";
const espera = params.get("espera") || "";
const estado = (params.get("estado") || "verde").toLowerCase();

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