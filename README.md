# Sistema de Autenticación - Guía de Instalación

## Descripción
Sistema de login/registro con control de 3 intentos de contraseña, separación entre administrador y cliente (usuario), y acceso al formulario de datos.

## Archivos Creados

### Archivos de Autenticación
- **login.html** - Interfaz de login y registro
- **auth.php** - Lógica de autenticación con control de intentos
- **registro.php** - Lógica de registro de nuevos usuarios
- **logout.php** - Cierre de sesión
- **verificar_sesion.php** - Verifica si hay sesión activa

### Archivos de Estilos
- **styles_login.css** - Estilos para login/registro
- **styles_admin.css** - Estilos para panel de administrador

### Archivos de JavaScript
- **script_login.js** - Lógica de tabs y validación de login

### Panel de Administrador
- **admin_dashboard.php** - Panel para ver y gestionar registros
- **eliminar_registro.php** - Elimina registros de la tabla datos

### Archivos de Configuración
- **crear_tablas.sql** - Script SQL para crear tablas

## Pasos de Configuración

### 1. Base de Datos
Abre phpMyAdmin y ejecuta el contenido del archivo `crear_tablas.sql`:

```sql
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    tipo ENUM('cliente', 'admin') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE datos ADD COLUMN fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP;
```

### 2. Crear Usuario Admin (Opcional)
En phpMyAdmin, ejecuta:
```sql
INSERT INTO usuarios (usuario, correo, password, tipo) 
VALUES ('admin', 'admin@example.com', 'admin123', 'admin');
```

### 3. Acceder al Sistema
- Abre en tu navegador: `http://localhost/formulario/login.html`
- Para clientes: usa "Cliente" como tipo de cuenta
- Para administrador: usa "Administrador" como tipo de cuenta

## Características

### Login
- Campo de usuario
- Campo de contraseña
- Selección de tipo (Cliente/Administrador)
- Control de 3 intentos fallidos
- Mensaje de error después de 3 intentos

### Registro
- Crear nuevo usuario (solo como cliente)
- Validar que las contraseñas coincidan
- Contraseña mínima de 6 caracteres
- Usuario mínimo de 3 caracteres
- Validar email único y válido

### Flujo de Usuario
1. Usuario se registra o inicia sesión
2. Se valida usuario y contraseña (máx 3 intentos)
3. Si es exitoso, se crea sesión
4. Cliente accede al formulario (index.html)
5. Administrador accede al panel (admin_dashboard.php)

### Panel de Administrador
- Ver todos los registros del formulario
- Eliminar registros
- Ver fecha de registro

### Seguridad
- Sesiones para mantener usuario logueado
- Verificación de sesión antes de acceder al formulario
- Límite de 3 intentos de contraseña
- Redirección automática al login si no hay sesión

## Flujo de Archivos

```
login.html (Interfaz login/registro)
    ↓
auth.php (Valida login) → Sesión → index.html (Formulario Cliente)
                                 → admin_dashboard.php (Panel Admin)
    ↓
registro.php (Nuevo usuario)

index.html (Formulario)
    ↓
Datos.php (Guarda datos)
    ↓
admin_dashboard.php (Admin ve registros)
    ↓
eliminar_registro.php (Admin elimina)
```

## Notas Importantes

- **Contraseñas**: Actualmente se guardan en texto plano. Para producción, usa `password_hash()` de PHP
- **Intentos**: Se reinician cuando inicia sesión correctamente
- **Base de datos**: Asegúrate que tu base de datos "formulario_db" exista
- **Usuarios**: Solo los administradores pueden ver y eliminar registros

## URLs del Sistema

- Inicio: `http://localhost/formulario/login.html`
- Formulario (después de login): `http://localhost/formulario/index.html`
- Panel Admin: `http://localhost/formulario/admin_dashboard.php`
- Cerrar sesión: `http://localhost/formulario/logout.php`
