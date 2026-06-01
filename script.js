const formulario = document.getElementById("Formulario");
const mensaje = document.getElementById("mensaje");

formulario.addEventListener("submit", function(e) {

    e.preventDefault();

    let nombre = document.getElementById("Nombre").value;
    let correo = document.getElementById("correo").value;
    let password = document.getElementById("password").value;
    let edad = document.getElementById("edad").value;

    if (nombre === "" || correo === "" || password === "" || edad === "") {
        mensaje.style.color = "red";
        mensaje.textContent = "Todos los campos son obligatorios";
    } else {
        mensaje.style.color = "green";
        mensaje.textContent = "Formulario enviado correctamente";
        formulario.submit();
        formulario.reset();
    }
});
