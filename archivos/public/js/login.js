const destinos = {
    cliente: "/HTML/Dashboardcliente.html",
    local: "/HTML/local.html",
    gerente: "/HTML/local.html",
    administrador: "/HTML/Admin.html"
};

const formLogin = document.getElementById("formLogin");
const campoDocumento = document.getElementById("documento");
const campoPassword = document.getElementById("password");

const LARGO_DOCUMENTO = 10;
const LARGO_MIN_PASSWORD = 8;
const LARGO_MAX_PASSWORD = 64;
const caracteresNoPermitidos = /[^A-Za-z0-9!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?~`]/g;

campoDocumento.setAttribute("inputmode", "numeric");
campoDocumento.setAttribute("maxlength", LARGO_DOCUMENTO);

campoDocumento.addEventListener("input", function () {
    this.value = this.value.replace(/[^0-9]/g, "").slice(0, LARGO_DOCUMENTO);
});

campoDocumento.addEventListener("keydown", function (e) {
    const teclasControl = ["Backspace", "Delete", "Tab", "Enter", "ArrowLeft", "ArrowRight", "Home", "End"];
    if (e.ctrlKey || e.metaKey || teclasControl.includes(e.key)) return;
    if (!/^[0-9]$/.test(e.key)) e.preventDefault();
});

// Contraseña: sin espacios ni caracteres raros, máximo 64
campoPassword.setAttribute("maxlength", LARGO_MAX_PASSWORD);

campoPassword.addEventListener("input", function () {
    this.value = this.value.replace(caracteresNoPermitidos, "").slice(0, LARGO_MAX_PASSWORD);
});

formLogin.addEventListener("submit", function (event) {

    event.preventDefault();

    const documento = campoDocumento.value.trim();
    const password = campoPassword.value;
    const rol = document.querySelector('input[name="rol"]:checked').value;

    if (documento === "") {
        alert("Ingresa tu número de documento.");
        campoDocumento.focus();
        return;
    }

    if (!/^[0-9]+$/.test(documento)) {
        alert("El documento solo debe contener números, sin espacios, puntos ni letras.");
        campoDocumento.focus();
        return;
    }

    if (documento.length !== LARGO_DOCUMENTO) {
        alert("El documento debe tener exactamente " + LARGO_DOCUMENTO +
              " dígitos (llevas " + documento.length + ").");
        campoDocumento.focus();
        return;
    }

    if (/^(\d)\1+$/.test(documento)) {
        alert("El número de documento no es válido.");
        campoDocumento.focus();
        return;
    }
    if (password === "") {
        alert("Ingresa tu contraseña.");
        campoPassword.focus();
        return;
    }

    const faltantes = [];

    if (password.length < LARGO_MIN_PASSWORD || password.length > LARGO_MAX_PASSWORD) {
        faltantes.push("- Entre " + LARGO_MIN_PASSWORD + " y " + LARGO_MAX_PASSWORD + " caracteres");
    }

    if (/\s/.test(password)) {
        faltantes.push("- Sin espacios");
    }

    if (!/[a-z]/.test(password)) {
        faltantes.push("- Al menos una letra minúscula");
    }

    if (!/[A-Z]/.test(password)) {
        faltantes.push("- Al menos una letra mayúscula");
    }

    if (!/[0-9]/.test(password)) {
        faltantes.push("- Al menos un número");
    }

    if (!/[^A-Za-z0-9\s]/.test(password)) {
        faltantes.push("- Al menos un carácter especial (por ejemplo: ! @ # $ % & *)");
    }

    if (password.includes(documento)) {
        faltantes.push("- No puede contener tu número de documento");
    }

    if (faltantes.length > 0) {
        alert("La contraseña no cumple con:\n\n" + faltantes.join("\n"));
        campoPassword.focus();
        return;
    }

    window.location.href = destinos[rol];

});
function mostrarPassword() {

    const password = document.getElementById("password");
    const icono = document.querySelector(".mostrar-password i");

    if (password.type === "password") {

        password.type = "text";

        icono.classList.remove("fa-eye");
        icono.classList.add("fa-eye-slash");

    } else {

        password.type = "password";

        icono.classList.remove("fa-eye-slash");
        icono.classList.add("fa-eye");

    }

}