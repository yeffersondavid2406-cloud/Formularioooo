<?php
// Incluir configuración
require_once('database/config.php');

// Conectar a base de datos
$conexion = conectarBD();

// Nuevo usuario y contraseña
$nuevo_usuario ='Yefferson';
$nueva_password ='240506';

// Actualizar administrador (suponiendo que hay al menos un registro)
$sql = "UPDATE " . TABLA_USUARIOS . " SET usuario = ?, password = ? LIMIT 1";
$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error en la consulta: " . $conexion->error);
}

$stmt->bind_param("ss", $nuevo_usuario, $nueva_password);

if ($stmt->execute()) {
    echo "✅ Administrador actualizado exitosamente<br>";
    echo "Usuario: <strong>Yefferson</strong><br>";
    echo "Contraseña: <strong>240506</strong><br><br>";
    echo "Ahora puedes <a href='auth/login.php'>acceder al sistema</a>";
} else {
    echo "❌ Error al actualizar: " . $stmt->error;
}

$stmt->close();
$conexion->close();
?>
