<?php
session_start();

// Limpiar intentos fallidos y sesión
$_SESSION['intentos_fallidos'] = 0;
$_SESSION['intentos_restantes'] = 3;
unset($_SESSION['error_login']);

echo "✅ Sesión limpiada correctamente<br><br>";
echo "Ahora puedes <a href='auth/login.php'>acceder con las nuevas credenciales</a><br>";
echo "Usuario: <strong>Yefferson</strong><br>";
echo "Contraseña: <strong>240506</strong>";
?>
