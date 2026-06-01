<?php
session_start();

// Verificar si hay sesión activa
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$conexion = mysqli_connect("localhost","root","","formulario_db");

if(!$conexion){
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener datos del formulario con validación
$nombre = isset($_POST['Nombre']) ? trim($_POST['Nombre']) : '';
$correo = isset($_POST['Correo']) ? trim($_POST['Correo']) : '';
$contrasena = isset($_POST['Contrasena']) ? $_POST['Contrasena'] : '';
$edad = isset($_POST['Edad']) ? intval($_POST['Edad']) : 0;
$usuario_id = $_SESSION['usuario_id'] ?? NULL;

// Validaciones básicas
if (empty($nombre) || empty($correo) || empty($contrasena) || $edad <= 0) {
    $_SESSION['error'] = "Por favor completa todos los campos correctamente";
    header("Location: index.html");
    exit();
}

// Validar email
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "El correo no es válido";
    header("Location: index.html");
    exit();
}

// Usar consulta preparada para evitar inyección SQL
$sql = "INSERT INTO datos (Nombre, Correo, Contrasena, Edad, usuario_id, fecha_creacion) 
        VALUES (?, ?, ?, ?, ?, NOW())";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    $_SESSION['error'] = "Error en la consulta: " . $conexion->error;
    header("Location: index.html");
    exit();
}

// Vincular parámetros (s=string, i=integer)
$stmt->bind_param("sssi", $nombre, $correo, $contrasena, $edad, $usuario_id);

if ($stmt->execute()) {
    $_SESSION['success'] = "Datos enviados correctamente";
    header("Location: index.html");
    exit();
} else {
    $_SESSION['error'] = "Error al guardar: " . $stmt->error;
    header("Location: index.html");
    exit();
}

$stmt->close();
mysqli_close($conexion);
?>