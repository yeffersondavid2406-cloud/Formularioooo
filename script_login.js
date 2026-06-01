// Manejo de tabs
const tabBtns = document.querySelectorAll(".tab-btn");
const tabContents = document.querySelectorAll(".tab-content");

tabBtns.forEach(btn => {
    btn.addEventListener("click", function() {
        const tabName = this.getAttribute("data-tab");
        
        // Remover clase active de todos los botones y contenidos
        tabBtns.forEach(b => b.classList.remove("active"));
        tabContents.forEach(content => content.classList.remove("active"));
        
        // Agregar clase active al botón y contenido actual
        this.classList.add("active");
        document.getElementById(tabName).classList.add("active");
    });
});

// Mostrar mensajes de error/éxito desde PHP
window.addEventListener("load", function() {
    // Obtener parámetros de la URL
    const urlParams = new URLSearchParams(window.location.search);
    const mensajeError = urlParams.get('error');
    const mensajeExito = urlParams.get('success');
    
    const mensajeLogin = document.getElementById("mensaje_login");
    const mensajeRegistro = document.getElementById("mensaje_registro");
    
    if (mensajeError) {
        if (mensajeError === 'login') {
            mensajeLogin.classList.add("error");
            mensajeLogin.textContent = "Usuario o contraseña incorrectos";
        }
        // Limpiar URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (mensajeExito) {
        if (mensajeExito === 'registro') {
            mensajeRegistro.classList.add("success");
            mensajeRegistro.textContent = "Registro exitoso. Por favor inicia sesión";
            tabBtns[0].click(); // Cambiar a tab login
        }
    }
});

// Manejo del formulario de registro
const formularioRegistro = document.getElementById("FormularioRegistro");
const mensajeRegistro = document.getElementById("mensaje_registro");

if (formularioRegistro) {
    formularioRegistro.addEventListener("submit", function(e) {
        e.preventDefault();
        
        const password = document.getElementById("password_registro").value;
        const passwordConfirmacion = document.getElementById("password_confirmacion").value;
        
        // Validar que las contraseñas coincidan
        if (password !== passwordConfirmacion) {
            mensajeRegistro.classList.add("error");
            mensajeRegistro.classList.remove("success");
            mensajeRegistro.textContent = "Las contraseñas no coinciden";
            return;
        }
        
        // Validar longitud mínima de contraseña
        if (password.length < 6) {
            mensajeRegistro.classList.add("error");
            mensajeRegistro.classList.remove("success");
            mensajeRegistro.textContent = "La contraseña debe tener al menos 6 caracteres";
            return;
        }
        
        // Si todo es válido, enviar formulario
        this.submit();
    });
}

// Manejo del formulario de login
const formularioLogin = document.getElementById("FormularioLogin");
const mensajeLogin = document.getElementById("mensaje_login");
const intentosRestantes = document.getElementById("intentos_restantes");

if (formularioLogin) {
    formularioLogin.addEventListener("submit", function(e) {
        e.preventDefault();
        
        const usuario = document.getElementById("usuario_login").value;
        const password = document.getElementById("password_login").value;
        const tipo = document.getElementById("tipo_login").value;
        
        // Validaciones básicas
        if (usuario === "" || password === "" || tipo === "") {
            mensajeLogin.classList.add("error");
            mensajeLogin.classList.remove("success");
            mensajeLogin.textContent = "Por favor completa todos los campos";
            return;
        }
        
        // Enviar formulario
        this.submit();
    });
}

// Mostrar intentos restantes desde PHP (si existen)
function mostrarIntentos(intentos) {
    if (intentos && intentos < 3) {
        intentosRestantes.classList.add("mostrar");
        intentosRestantes.textContent = `Intentos restantes: ${intentos}`;
    }
}
