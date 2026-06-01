<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Formulario</title>
    <link rel="stylesheet" href="../assets/css/styles_login.css">
</head>
<body>
    <div class="contenedor-login">
        <h1>Sistema de Formulario</h1>
        
        <!-- Tabs para cambiar entre Login y Registro -->
        <div class="tabs">
            <button class="tab-btn active" data-tab="login">Iniciar Sesión</button>
            <button class="tab-btn" data-tab="registro">Registrarse</button>
        </div>

        <!-- Formulario de Login -->
        <div id="login" class="tab-content active">
            <h2>Iniciar Sesión</h2>
            
            <?php
            // Mostrar mensaje de error si existe
            if (isset($_SESSION['error_login'])) {
                echo '<div class="mensaje error" id="mensaje_login">' . htmlspecialchars($_SESSION['error_login']) . '</div>';
                unset($_SESSION['error_login']);
            } else {
                echo '<p id="mensaje_login" class="mensaje"></p>';
            }
            
            // Mostrar intentos restantes
            if (isset($_SESSION['intentos_restantes']) && $_SESSION['intentos_restantes'] > 0 && $_SESSION['intentos_restantes'] < 3) {
                echo '<div class="intentos mostrar">Intentos restantes: ' . $_SESSION['intentos_restantes'] . '</div>';
            }
            ?>
            
            <form id="FormularioLogin" method="post" action="auth.php">
                <div class="grupo">
                    <label for="usuario_login">Usuario</label>
                    <input type="text" id="usuario_login" name="usuario" placeholder="Tu nombre de usuario" required>
                </div>

                <div class="grupo">
                    <label for="password_login">Contraseña</label>
                    <input type="password" id="password_login" name="password" placeholder="••••••••" required>
                </div>

                <div class="grupo">
                    <label for="tipo_login">Tipo de Cuenta</label>
                    <select id="tipo_login" name="tipo" required>
                        <option value="">Selecciona una opción</option>
                        <option value="cliente">Cliente</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>

                <button type="submit">Iniciar Sesión</button>
            </form>
            
            <div id="info_demo" class="info-demo">
                <p><strong>Datos de prueba Admin:</strong></p>
                <p>Usuario: Yefferson | Contraseña: 240506</p>
            </div>
        </div>

        <!-- Formulario de Registro -->
        <div id="registro" class="tab-content">
            <h2>Registrarse</h2>
            
            <?php
            // Mostrar mensaje de éxito o error en registro
            if (isset($_SESSION['success_registro'])) {
                echo '<div class="mensaje success" id="mensaje_registro">' . htmlspecialchars($_SESSION['success_registro']) . '</div>';
                unset($_SESSION['success_registro']);
            } elseif (isset($_SESSION['error_registro'])) {
                echo '<div class="mensaje error" id="mensaje_registro">' . htmlspecialchars($_SESSION['error_registro']) . '</div>';
                unset($_SESSION['error_registro']);
            } else {
                echo '<p id="mensaje_registro" class="mensaje"></p>';
            }
            ?>
            
            <form id="FormularioRegistro" method="post" action="registro.php">
                <div class="grupo">
                    <label for="usuario_registro">Usuario</label>
                    <input type="text" id="usuario_registro" name="usuario" placeholder="Elige un nombre de usuario" required minlength="3">
                </div>

                <div class="grupo">
                    <label for="correo_registro">Correo</label>
                    <input type="email" id="correo_registro" name="correo" placeholder="tu@correo.com" required>
                </div>

                <div class="grupo">
                    <label for="password_registro">Contraseña</label>
                    <input type="password" id="password_registro" name="password" placeholder="••••••••" required minlength="6">
                </div>

                <div class="grupo">
                    <label for="password_confirmacion">Confirmar Contraseña</label>
                    <input type="password" id="password_confirmacion" name="password_confirmacion" placeholder="••••••••" required minlength="6">
                </div>

                <div class="grupo">
                    <label for="tipo_registro">Tipo de Cuenta</label>
                    <select id="tipo_registro" name="tipo" required>
                        <option value="">Selecciona una opción</option>
                        <option value="cliente">Cliente</option>
                    </select>
                </div>

                <button type="submit">Registrarse</button>
            </form>
        </div>
    </div>

    <script src="../assets/js/script_login.js"></script>
</body>
</html>
