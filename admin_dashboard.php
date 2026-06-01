<?php
session_start();

// Incluir configuración
require_once('../database/config.php');

// Verificar si el usuario está logueado y es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit();
}

// Conectar a base de datos
$conexion = conectarBD();

// Obtener todos los datos del formulario (usando constante TABLA_DATOS)
$sql = "SELECT * FROM " . TABLA_DATOS . " ORDER BY fecha_creacion DESC";
$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administrador</title>
    <link rel="stylesheet" href="/assets/css/styles_admin.css">
</head>
<body>
    <div class="contenedor-admin">
        <div class="header-admin">
            <h1>Panel de Administrador</h1>
            <div class="admin-info">
                <span>Bienvenido: <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                <a href="../auth/logout.php" class="btn-logout">Cerrar Sesión</a>
            </div>
        </div>

        <div class="contenido-admin">
            <h2>Registros de Formularios</h2>
            
            <?php
            if (mysqli_num_rows($resultado) > 0) {
                echo '<table class="tabla-datos">';
                echo '<thead>';
                echo '<tr>';
                echo '<th>ID</th>';
                echo '<th>Nombre</th>';
                echo '<th>Correo</th>';
                echo '<th>Edad</th>';
                echo '<th>Fecha de Registro</th>';
                echo '<th>Acciones</th>';
                echo '</tr>';
                echo '</thead>';
                echo '<tbody>';
                
                while ($row = mysqli_fetch_assoc($resultado)) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($row['id']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Nombre']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Correo']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['Edad']) . '</td>';
                    echo '<td>' . (isset($row['fecha_creacion']) ? htmlspecialchars($row['fecha_creacion']) : 'N/A') . '</td>';
                    echo '<td>';
                    echo '<a href="eliminar_registro.php?id=' . $row['id'] . '" class="btn-eliminar" onclick="return confirm(\'¿Estás seguro de que deseas eliminar este registro?\')">Eliminar</a>';
                    echo '</td>';
                    echo '</tr>';
                }
                
                echo '</tbody>';
                echo '</table>';
            } else {
                echo '<p class="sin-datos">No hay registros de formularios aún.</p>';
            }
            ?>
        </div>
    </div>
</body>
</html>

<?php
mysqli_close($conexion);
?>
