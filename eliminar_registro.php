<?php
session_start();

// Incluir configuración
require_once('../database/config.php');

// Verificar si el usuario es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Conectar a base de datos
$conexion = conectarBD();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Usar constante TABLA_DATOS
    $sql = "DELETE FROM " . TABLA_DATOS . " WHERE id = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: admin_dashboard.php?mensaje=Registro eliminado correctamente");
    } else {
        header("Location: admin_dashboard.php?error=Error al eliminar el registro");
    }
    
    $stmt->close();
} else {
    header("Location: admin_dashboard.php");
}

mysqli_close($conexion);
?>
