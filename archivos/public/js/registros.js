const formulario = document.getElementById("formRegistro");
const mensaje = document.getElementById("mensajeRegistro");

const campoTipo = document.getElementById("tipoDocumento");
const campoDocumento = document.getElementById("documento");
const campoNombre = document.getElementById("nombre");
const campoApellido = document.getElementById("apellido");
const campoCorreo = document.getElementById("correo");
const campoTelefono = document.getElementById("telefono");
const campoPassword = document.getElementById("password");
const campoConfirmar = document.getElementById("confirmarPassword");
const correoValido = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const soloNumeros = /^[0-9]+$/;
const soloLetras = /^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]+(?:[ '-][a-zA-ZáéíóúÁÉÍÓÚñÑüÜ]+)*$/;
const alfanumerico = /^[a-zA-Z0-9]+$/;
const telefonoColombia = /^3[0-9]{9}$/; // celular colombiano: 10 dígitos, empieza por 3
function reglaDocumento() {
    const opcion = campoTipo.options[campoTipo.selectedIndex];
    const texto = ((opcion ? opcion.value + " " + opcion.text : "")).toLowerCase();

    if (texto.includes("pasaporte") || texto.includes("pas")) {
        return { nombre: "pasaporte", min: 6, max: 12, soloDigitos: false };
    }
    if (texto.includes("extranjer") || /\bce\b/.test(texto)) {
        return { nombre: "cédula de extranjería", min: 6, max: 10, soloDigitos: true };
    }
    if (texto.includes("identidad") || /\bti\b/.test(texto)) {
        return { nombre: "tarjeta de identidad", min: 10, max: 11, soloDigitos: true };
    }
    // Cédula de ciudadanía (por defecto): exactamente 10 dígitos
    return { nombre: "cédula de ciudadanía", min: 10, max: 10, soloDigitos: true };
}
campoDocumento.addEventListener("input", function () {
    const regla = reglaDocumento();
    this.value = regla.soloDigitos
        ? this.value.replace(/[^0-9]/g, "")
        : this.value.replace(/[^a-zA-Z0-9]/g, "");
    this.value = this.value.slice(0, regla.max);
});

campoTipo.addEventListener("change", function () {
    campoDocumento.value = "";
    campoDocumento.maxLength = reglaDocumento().max;
    limpiarMensaje();
});

campoTelefono.addEventListener("input", function () {
    this.value = this.value.replace(/[^0-9]/g, "").slice(0, 10);
});

[campoNombre, campoApellido].forEach(function (campo) {
    campo.addEventListener("input", function () {
        this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ '-]/g, "");
    });
});

campoCorreo.addEventListener("input", function () {
    this.value = this.value.replace(/\s/g, "");
});
function errorDocumentoIncompleto() {
    const regla = reglaDocumento();
    const valor = campoDocumento.value.trim();
    if (valor.length >= regla.min) return "";
    const rango = regla.min === regla.max
        ? regla.min + " dígitos"
        : "mínimo " + regla.min + " caracteres";
    return "Completa el número de documento: debe tener " + rango +
           " (llevas " + valor.length + ").";
}

function errorTelefonoIncompleto() {
    const valor = campoTelefono.value.trim();
    if (valor.length < 10) {
        return "Completa el teléfono: debe tener 10 dígitos (llevas " + valor.length + ").";
    }
    if (!telefonoColombia.test(valor)) {
        return "El teléfono debe empezar por 3 (ej: 3001234567).";
    }
    return "";
}
function bloquearAvance(campo, validar, volverA) {

    // Tab (hacia adelante) o Enter: se bloquea si está incompleto
    campo.addEventListener("keydown", function (e) {
        if ((e.key === "Tab" && !e.shiftKey) || e.key === "Enter") {
            const error = validar();
            if (error) {
                e.preventDefault();
                mostrarError(error);
            }
        }
    });

    // Clic en otro campo: si dejó algo a medias, se devuelve el cursor
    campo.addEventListener("blur", function (e) {
        if (campo.value.trim() === "") return;               // vacío: lo valida el envío
        if (volverA.includes(e.relatedTarget)) return;       // ir hacia atrás permitido
        const error = validar();
        if (error) {
            mostrarError(error);
            setTimeout(function () { campo.focus(); }, 0);
        }
    });
}

bloquearAvance(campoDocumento, errorDocumentoIncompleto, [campoTipo]);
bloquearAvance(campoTelefono, errorTelefonoIncompleto, [campoCorreo]);

function erroresPassword(pass) {
    const faltan = [];
    if (pass.length < 8) faltan.push("mínimo 8 caracteres");
    if (!/[A-Z]/.test(pass)) faltan.push("1 mayúscula");
    if (!/[a-z]/.test(pass)) faltan.push("1 minúscula");
    if (!/[0-9]/.test(pass)) faltan.push("1 número");
    if (!/[^A-Za-z0-9]/.test(pass)) faltan.push("1 carácter especial (ej: ! @ # $ %)");
    if (/\s/.test(pass)) faltan.push("sin espacios");
    return faltan;
}
campoPassword.addEventListener("input", function () {
    const faltan = erroresPassword(this.value);
    if (this.value === "") {
        limpiarMensaje();
    } else if (faltan.length > 0) {
        mostrarError("La contraseña necesita: " + faltan.join(", ") + ".");
    } else {
        mostrarExito("Contraseña segura.");
    }
    avisarCoincidencia();
});

campoConfirmar.addEventListener("input", avisarCoincidencia);

function avisarCoincidencia() {
    if (campoConfirmar.value === "") return;
    if (campoPassword.value !== campoConfirmar.value) {
        mostrarError("Las contraseñas no coinciden.");
    } else if (erroresPassword(campoPassword.value).length === 0) {
        mostrarExito("Las contraseñas coinciden.");
    }
}
formulario.addEventListener("submit", function (event) {

    event.preventDefault();

    const tipoDocumento = campoTipo.value;
    const documento = campoDocumento.value.trim();
    const nombre = campoNombre.value.trim();
    const apellido = campoApellido.value.trim();
    const correo = campoCorreo.value.trim();
    const telefono = campoTelefono.value.trim();
    const password = campoPassword.value;
    const confirmarPassword = campoConfirmar.value;
    const terminos = document.getElementById("terminos").checked;
    if (tipoDocumento === "") {
        mostrarError("Selecciona un tipo de documento.", campoTipo);
        return;
    }
    const regla = reglaDocumento();

    if (documento === "") {
        mostrarError("Ingresa tu número de documento.", campoDocumento);
        return;
    }
    if (regla.soloDigitos && !soloNumeros.test(documento)) {
        mostrarError("El número de documento solo debe contener números.", campoDocumento);
        return;
    }
    if (!regla.soloDigitos && !alfanumerico.test(documento)) {
        mostrarError("El pasaporte solo puede contener letras y números.", campoDocumento);
        return;
    }
    if (regla.soloDigitos && /^(\d)\1+$/.test(documento)) {
        mostrarError("El número de documento no es válido.", campoDocumento);
        return;
    }
    if (documento.length < regla.min || documento.length > regla.max) {
        const rango = regla.min === regla.max
            ? regla.min + " dígitos"
            : "entre " + regla.min + " y " + regla.max + " caracteres";
        mostrarError("La " + regla.nombre + " debe tener " + rango + ".", campoDocumento);
        return;
    }
    if (nombre.length < 2 || !soloLetras.test(nombre)) {
        mostrarError("El nombre solo debe contener letras (mínimo 2).", campoNombre);
        return;
    }
    if (apellido.length < 2 || !soloLetras.test(apellido)) {
        mostrarError("El apellido solo debe contener letras (mínimo 2).", campoApellido);
        return;
    }
    if (!correoValido.test(correo)) {
        mostrarError("Ingresa un correo electrónico válido (ej: nombre@correo.com).", campoCorreo);
        return;
    }

    if (!soloNumeros.test(telefono)) {
        mostrarError("El teléfono solo debe contener números.", campoTelefono);
        return;
    }
    if (!telefonoColombia.test(telefono)) {
        mostrarError("El teléfono debe tener 10 dígitos y empezar por 3 (ej: 3001234567).", campoTelefono);
        return;
    }
    const faltan = erroresPassword(password);
    if (faltan.length > 0) {
        mostrarError("La contraseña necesita: " + faltan.join(", ") + ".", campoPassword);
        return;
    }

    if (password !== confirmarPassword) {
        mostrarError("Las contraseñas no coinciden.", campoConfirmar);
        return;
    }

    if (!terminos) {
        mostrarError("Debes aceptar los términos y condiciones.");
        return;
    }

    mostrarExito("Registro validado correctamente.");

    setTimeout(function () {
        window.location.href = "login.html";
    }, 1500);
});
function mostrarError(texto, campo) {
    mensaje.textContent = texto;
    mensaje.className = "error";
    if (campo) campo.focus();
}

function mostrarExito(texto) {
    mensaje.textContent = texto;
    mensaje.className = "exito";
}

function limpiarMensaje() {
    mensaje.textContent = "";
    mensaje.className = "";
}
function mostrarPassword(idCampo, boton) {
    const campo = document.getElementById(idCampo);
    const icono = boton.querySelector("i");

    if (campo.type === "password") {
        campo.type = "text";
        icono.classList.remove("fa-eye");
        icono.classList.add("fa-eye-slash");
    } else {
        campo.type = "password";
        icono.classList.remove("fa-eye-slash");
        icono.classList.add("fa-eye");
    }
}