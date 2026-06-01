<?php
/**
 * ARCHIVO DE CONFIGURACIÓN CENTRAL
 * 
 * Este archivo contiene toda la configuración de la base de datos
 * Cambiar aquí los nombres de tablas se aplicará automáticamente en todo el sistema
 */

// ===== CONFIGURACIÓN DE BASE DE DATOS =====
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'formulario_db');

// ===== NOMBRES DE TABLAS (EDITA AQUÍ SI QUIERES CAMBIAR LOS NOMBRES) =====
define('TABLA_USUARIOS', 'administrador');
define('TABLA_DATOS', 'datos');

// ===== CONEXIÓN A BASE DE DATOS =====
function conectarBD() {
    $conexion = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if (!$conexion) {
        die("Error de conexión a la base de datos: " . mysqli_connect_error());
    }
    
    // Establecer charset UTF-8
    mysqli_set_charset($conexion, "utf8mb4");
    
    return $conexion;
}

// ===== FUNCIONES DE SEGURIDAD =====
function sanitizar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

?>
