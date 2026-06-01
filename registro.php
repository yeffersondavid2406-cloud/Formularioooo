<?php
session_start();

// Incluir configuración
require_once('../database/config.php');

// Conectar a base de datos
$conexion = conectarBD();

// Obtener datos del formulario
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$tipo = isset($_POST['tipo']) ? $_POST['tipo'] : 'cliente';

// Validaciones
if (empty($usuario) || empty($correo) || empty($password)) {
    $_SESSION['error_registro'] = "Por favor completa todos los campos";
    header("Location: login.php");
    exit();
}

// Validar email
if (!validarEmail($correo)) {
    $_SESSION['error_registro'] = "El correo no es válido";
    header("Location: login.php");
    exit();
}

// Validar longitud de contraseña
if (strlen($password) < 6) {
    $_SESSION['error_registro'] = "La contraseña debe tener al menos 6 caracteres";
    header("Location: login.php");
    exit();
}

// Validar longitud de usuario
if (strlen($usuario) < 3) {
    $_SESSION['error_registro'] = "El usuario debe tener al menos 3 caracteres";
    header("Location: login.php");
    exit();
}

// Verificar si el usuario ya existe (usando constante TABLA_USUARIOS)
$sql_verificar = "SELECT id FROM " . TABLA_USUARIOS . " WHERE usuario = ? OR correo = ?";
$stmt_verificar = $conexion->prepare($sql_verificar);
$stmt_verificar->bind_param("ss", $usuario, $correo);
$stmt_verificar->execute();
$resultado_verificar = $stmt_verificar->get_result();

if ($resultado_verificar->num_rows > 0) {
    $_SESSION['error_registro'] = "El usuario o correo ya está registrado";
    header("Location: login.php");
    exit();
}
$sql_insertar = "INSERT INTO " . TABLA_USUARIOS . " (usuario, correo, password, tipo, fecha_registro) VALUES (?, ?, ?, ?, NOW())";
$stmt_insertar = $conexion->prepare($sql_insertar);
$stmt_insertar->bind_param("ssss", $usuario, $correo, $password, $tipo);

if ($stmt_insertar->execute()) {
    $_SESSION['success_registro'] = "Registro exitoso. Por favor inicia sesión";
    header("Location: login.php");
    exit();
} else {
    $_SESSION['error_registro'] = "Error al registrar: " . $stmt_insertar->error;
    header("Location: login.php");
    exit();
}

$stmt_verificar->close();
$stmt_insertar->close();
$conexion->close();
?>
