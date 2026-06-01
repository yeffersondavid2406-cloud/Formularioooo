<?php
session_start();

// Incluir configuración
require_once('../database/config.php');

// Conectar a base de datos
$conexion = conectarBD();

// Obtener datos del formulario
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$tipo = isset($_POST['tipo']) ? $_POST['tipo'] : '';

if (empty($usuario) || empty($password) || empty($tipo)) {
    $_SESSION['error_login'] = "Por favor completa todos los campos";
    header("Location: login.php");
    exit();
}

// Inicializar intentos fallidos si no existen
if (!isset($_SESSION['intentos_fallidos'])) {
    $_SESSION['intentos_fallidos'] = 0;
}

// Verificar si el usuario está bloqueado
if ($_SESSION['intentos_fallidos'] >= 3) {
    $_SESSION['error_login'] = "Demasiados intentos fallidos. Intenta más tarde.";
    header("Location: login.php");
    exit();
}

// Buscar usuario en la base de datos (usando constante TABLA_USUARIOS)
$sql = "SELECT * FROM " . TABLA_USUARIOS . " WHERE usuario = ?";
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $row = $resultado->fetch_assoc();
    
    // Verificar contraseña
    if ($password === $row['password']) {
        // Login exitoso
        $_SESSION['usuario_id'] = isset($row['id']) ? $row['id'] : null;
        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['tipo'] = $tipo; // Usar el tipo del formulario
        $_SESSION['intentos_fallidos'] = 0; // Resetear intentos
        
        // Redirigir según el tipo de usuario
        if ($tipo === 'admin') {
            header("Location: ../admin/admin_dashboard.php");
        } else {
            header("Location: ../cliente/index.html");
        }
        exit();
    } else {
        // Contraseña incorrecta
        $_SESSION['intentos_fallidos']++;
        $_SESSION['intentos_restantes'] = 3 - $_SESSION['intentos_fallidos'];
        
        if ($_SESSION['intentos_fallidos'] >= 3) {
            $_SESSION['error_login'] = "Demasiados intentos fallidos. Por favor, intenta más tarde.";
            header("Location: login.php");
        } else {
            $_SESSION['error_login'] = "Usuario o contraseña incorrectos. Intentos restantes: " . $_SESSION['intentos_restantes'];
            header("Location: login.php");
        }
        exit();
    }
} else {
    // Usuario no encontrado
    $_SESSION['intentos_fallidos']++;
    $_SESSION['intentos_restantes'] = 3 - $_SESSION['intentos_fallidos'];
    
    if ($_SESSION['intentos_fallidos'] >= 3) {
        $_SESSION['error_login'] = "Demasiados intentos fallidos. Por favor, intenta más tarde.";
        header("Location: login.php");
    } else {
        $_SESSION['error_login'] = "Usuario o contraseña incorrectos. Intentos restantes: " . $_SESSION['intentos_restantes'];
        header("Location: login.php");
    }
    exit();
}

$stmt->close();
$conexion->close();
?>
