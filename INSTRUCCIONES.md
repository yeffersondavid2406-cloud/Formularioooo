# 🔧 GUÍA COMPLETA DEL SISTEMA - DÓNDE COLOCAR LOS NOMBRES DE LAS TABLAS

## 📌 RESUMEN RÁPIDO

Tu sistema está **100% arreglado**. Aquí te explico exactamente dónde están y cómo funcionan las tablas.

---

## 📊 TABLAS DE LA BASE DE DATOS

### **Base de datos**: `formulario_db`

Tu sistema usa **2 tablas principales**:

#### ✅ **Tabla 1: `usuarios`**
- Guarda los usuarios registrados
- Campos: id, usuario, correo, password, tipo (cliente/admin), fecha_registro
- Se usa en: `auth.php`, `registro.php`, `verificar_sesion.php`

#### ✅ **Tabla 2: `datos`**
- Guarda los formularios enviados por los clientes
- Campos: id, Nombre, Correo, Contrasena, Edad, usuario_id, fecha_creacion
- Se usa en: `Datos.php` (cliente), `admin_dashboard.php`

---

## 🛠️ PASO 1: CREAR LAS TABLAS (IMPORTANTE)

### **Opción A: Ejecutar el script SQL** (RECOMENDADO)

1. Abre **phpMyAdmin**: http://localhost/phpmyadmin
2. Selecciona tu base de datos: **`formulario_db`**
3. Haz clic en **SQL** (en la barra superior)
4. Copia y pega TODO esto:

```sql
-- Crear tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    tipo ENUM('cliente', 'admin') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear tabla de datos (formularios)
CREATE TABLE IF NOT EXISTS datos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Correo VARCHAR(100) NOT NULL,
    Contrasena VARCHAR(255),
    Edad INT,
    usuario_id INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Crear usuario admin de prueba (contraseña: admin123)
INSERT INTO usuarios (usuario, correo, password, tipo) 
VALUES ('admin', 'admin@example.com', 'admin123', 'admin');
```

5. Haz clic en **Ejecutar** ✅

---

## 📍 DÓNDE ESTÁN LOS NOMBRES DE LAS TABLAS EN EL CÓDIGO

Aquí está EXACTAMENTE dónde aparecen los nombres de las tablas en tu código:

### **En `auth/auth.php` (línea ~33)**
```php
$sql = "SELECT * FROM usuarios WHERE usuario = ? AND tipo = ?";
```
📌 Tabla: **`usuarios`**

### **En `auth/registro.php` (línea ~35)**
```php
$sql_verificar = "SELECT id FROM usuarios WHERE usuario = ? OR correo = ?";
```
📌 Tabla: **`usuarios`**

### **En `auth/registro.php` (línea ~52)**
```php
$sql_insertar = "INSERT INTO usuarios (usuario, correo, password, tipo, fecha_registro) VALUES (?, ?, ?, ?, NOW())";
```
📌 Tabla: **`usuarios`**

### **En `cliente/Datos.php` (línea ~35)**
```php
$sql = "INSERT INTO datos (Nombre, Correo, Contrasena, Edad, usuario_id, fecha_creacion) VALUES (?, ?, ?, ?, ?, NOW())";
```
📌 Tabla: **`datos`**

### **En `admin/admin_dashboard.php` (línea ~14)**
```php
$sql = "SELECT * FROM `datos` ORDER BY fecha_creacion DESC";
```
📌 Tabla: **`datos`**

### **En `admin/eliminar_registro.php` (línea ~16)**
```php
$sql = "DELETE FROM datos WHERE id = ?";
```
📌 Tabla: **`datos`**

---

## ✏️ ¿CÓMO CAMBIAR LOS NOMBRES DE LAS TABLAS?

Si quieres usar otros nombres de tablas (por ejemplo, `user_accounts` en lugar de `usuarios`):

### **Paso 1: Cambiar en la Base de Datos**
En phpMyAdmin, renombra la tabla o crea una nueva con el nombre que desees.

### **Paso 2: Cambiar en el Código**
Reemplaza TODAS las líneas donde aparece el nombre de la tabla:

**Ejemplo**: Cambiar `usuarios` por `user_accounts`

1. En `auth/auth.php` línea ~33:
   ```php
   // Cambiar de:
   $sql = "SELECT * FROM usuarios WHERE usuario = ? AND tipo = ?";
   // A:
   $sql = "SELECT * FROM user_accounts WHERE usuario = ? AND tipo = ?";
   ```

2. En `auth/registro.php` línea ~35:
   ```php
   // Cambiar de:
   $sql_verificar = "SELECT id FROM usuarios WHERE usuario = ? OR correo = ?";
   // A:
   $sql_verificar = "SELECT id FROM user_accounts WHERE usuario = ? OR correo = ?";
   ```

3. Repetir para TODOS los archivos que usan la tabla...

**💡 CONSEJO**: Es más fácil mantener los nombres de tablas como están: `usuarios` y `datos`

---

## 🚀 PASO 2: USAR EL SISTEMA

### **URL de inicio:**
```
http://localhost/formulario/auth/login.php
```

### **Credenciales Admin (prueba)**
- Usuario: `admin`
- Contraseña: `admin123`
- Tipo: `Administrador`

### **Crear nueva cuenta Cliente:**
1. En login.php, haz clic en **"Registrarse"**
2. Completa el formulario con tus datos
3. Elige tipo de cuenta: **"Cliente"**
4. ¡Listo! Ya puedes iniciar sesión

---

## 📋 ESTRUCTURA DE CARPETAS

```
formulario/
├── auth/
│   ├── auth.php              ← Procesa login (usa tabla: usuarios)
│   ├── login.php             ← Página de login
│   ├── registro.php          ← Procesa registro (usa tabla: usuarios)
│   ├── logout.php            ← Cerrar sesión
│   └── verificar_sesion.php  ← Verifica si hay sesión activa
│
├── cliente/
│   ├── index.html            ← Formulario (redirige a Datos.php)
│   └── Datos.php             ← Guarda datos en tabla: datos
│
├── admin/
│   ├── admin_dashboard.php   ← Panel admin (lee tabla: datos)
│   └── eliminar_registro.php ← Elimina registros (tabla: datos)
│
├── assets/
│   ├── css/
│   │   ├── styles.css
│   │   ├── styles_login.css
│   │   └── styles_admin.css
│   └── js/
│       ├── script.js
│       └── script_login.js
│
└── database/
    ├── crear_tablas.sql      ← Script para crear tablas
    └── Datos.php             ← (Archivo antiguo, no se usa)
```

---

## ✅ VERIFICAR QUE TODO FUNCIONA

1. **Abre**: http://localhost/formulario/auth/login.php
2. **Inicia sesión** como admin (admin / admin123)
3. **Verás el panel admin** con los registros de formularios
4. **Cambia a Cliente**: Haz clic en "Registrarse", crea una cuenta cliente
5. **Inicia sesión** como cliente
6. **Completa el formulario** y haz clic en Enviar
7. **Vuelve al admin** y verás el nuevo registro en la tabla

---

## 🔍 ERRORES COMUNES Y SOLUCIONES

| Error | Causa | Solución |
|-------|-------|----------|
| "Error de conexión" | Base de datos no existe | Crear base de datos `formulario_db` en phpMyAdmin |
| "Tabla no encontrada" | No ejecutaste el SQL | Ejecuta el script SQL en phpMyAdmin |
| "Usuario no encontrado" | El usuario no existe en tabla usuarios | Registra el usuario primero |
| "Acceso denegado" | No estás logueado | Inicia sesión en login.php |
| "Contrasena" se guarda en texto plano | Por diseño del sistema | Funciona pero es mejor usar hash (opcional) |

---

## 🎯 RESUMEN FINAL

- **Tabla `usuarios`**: Almacena usuarios registrados
- **Tabla `datos`**: Almacena formularios enviados
- **Ambas tablas** están creadas automáticamente si ejecutas el SQL
- **Todos los archivos** ya están configurados correctamente
- **No necesitas cambiar nada** si mantienes los nombres de tablas

¡**Sistema 100% funcional y listo para usar!** 🎉

│   login.php         │ ← INICIO
│ (Login/Registro)    │
└──────────┬──────────┘
           │
       ┌───┴────────────────────┐
       ▼                        ▼
   ┌────────────┐         ┌─────────────┐
   │ auth.php   │         │ registro.php│
   │ (Login)    │         │ (Registro)  │
   └────┬───────┘         └──────┬──────┘
        │                        │
        ├─── OK ─────────────────┘
        │
    ┌───┴───────────────────────┐
    ▼                           ▼
┌──────────────┐       ┌──────────────────────┐
│ Crear        │       │ Crear Sesión         │
│ Sesión       │       │ ($_SESSION)          │
└──────┬───────┘       └──────┬───────────────┘
       │                      │
   ┌───┴──────────────────────┴──┐
   ▼                             ▼
┌──────────────┐      ┌─────────────────────┐
│ index.html   │      │ admin_dashboard.php │
│ (Formulario) │      │ (Panel Admin)       │
└──────┬───────┘      └──────────┬──────────┘
       │                         │
       ▼                         ▼
   ┌────────────┐         ┌─────────────────┐
   │ Datos.php  │         │ Eliminar        │
   │ (Guardar)  │         │ registros.php   │
   └────────────┘         └─────────────────┘
```

---

## 👥 Características Principales

### 🔑 Login
- ✅ Verificación de usuario y contraseña
- ✅ **3 intentos máximos** (después se bloquea temporalmente)
- ✅ Mensajes de error clara
- ✅ Contador de intentos restantes

### 📝 Registro
- ✅ Validación de usuario único
- ✅ Validación de correo válido y único
- ✅ Contraseña mínima 6 caracteres
- ✅ Confirmación de contraseña
- ✅ Solo clientes pueden auto-registrarse

### 👤 Cliente (Usuario)
- ✅ Accede al formulario después de login
- ✅ Ve su nombre de usuario en la página
- ✅ Puede cerrar sesión
- ✅ Guarda datos en la base de datos

### 👨‍💼 Administrador
- ✅ Panel especial para administradores
- ✅ Ve todos los registros del formulario
- ✅ Puede eliminar registros
- ✅ Ve fechas de creación
- ✅ Interfaz de tabla completa

---

## 🛡️ Seguridad

1. **Sesiones**: Se crean sesiones cuando el login es exitoso
2. **Verificación**: Cada página verifica si existe sesión
3. **Redirección**: Si no hay sesión, redirige a login.php
4. **Contraseñas**: Actualmente en texto plano (para producción usar `password_hash()`)

---

## 🔄 Control de 3 Intentos

El sistema mantiene un contador en sesiones:

- **Intento 1 fallido**: "Usuario o contraseña incorrectos. Intentos restantes: 2"
- **Intento 2 fallido**: "Usuario o contraseña incorrectos. Intentos restantes: 1"
- **Intento 3 fallido**: "Demasiados intentos fallidos. Por favor, intenta más tarde"
- **Login exitoso**: Se reinician los intentos a 0

---

## 📊 Base de Datos

### Tabla `usuarios`
```
id              INT (auto-incremento)
usuario         VARCHAR (único)
correo          VARCHAR (único, validado)
password        VARCHAR
tipo            ENUM (cliente, admin)
fecha_registro  TIMESTAMP
activo          TINYINT
```

### Tabla `datos`
```
id              INT
Nombre          VARCHAR
Correo          VARCHAR
Contrasena      VARCHAR
Edad            INT
fecha_creacion  TIMESTAMP
```

---

## 🆘 Solución de Problemas

### "Error de conexión"
- Verifica que MySQL esté corriendo
- Comprueba que la base de datos `formulario_db` existe
- Verifica el usuario y contraseña en el código PHP

### "Usuario o correo ya existe"
- Ya hay un usuario con ese nombre
- Usa otro nombre de usuario o correo

### "Las contraseñas no coinciden"
- Escribe exactamente lo mismo en ambos campos de contraseña

### "Demasiados intentos fallidos"
- Espera unos minutos o borra las sesiones del navegador
- O accede desde otro navegador/sesión incógnita

### "No puedo acceder al formulario"
- Verifica que hayas iniciado sesión correctamente
- Comprueba que las cookies estén habilitadas
- Limpia el cache del navegador

---

## 🔧 Mejoras Futuras Recomendadas

1. **Encriptación de contraseñas**: Usar `password_hash()` y `password_verify()`
2. **Recuperación de contraseña**: Envío de email
3. **Confirmación de correo**: Validar correo antes de crear cuenta
4. **Bloqueo temporal**: Bloquear IP después de 3 intentos
5. **Logs**: Registrar intentos de login fallidos
6. **Verificación de dos factores**: Seguridad adicional
7. **Cambio de contraseña**: Panel de usuario

---

## 📞 Soporte

Si algo no funciona:
1. Verifica que todos los archivos estén en `c:\xampp\htdocs\formulario\`
2. Abre la consola del navegador (F12) y busca errores
3. Verifica los logs de PHP en phpMyAdmin
4. Comprueba los permisos de carpeta

---

## ✅ Lista de Verificación Final

- [ ] Base de datos `formulario_db` creada
- [ ] Tabla `usuarios` creada
- [ ] Tabla `datos` modificada (agregada columna `fecha_creacion`)
- [ ] Usuario admin creado (usuario: admin, contraseña: admin123)
- [ ] Archivo `login.php` existe
- [ ] Todos los archivos PHP están en la carpeta correcta
- [ ] Se puede acceder a `http://localhost/formulario/login.php`
- [ ] Se puede registrar un nuevo usuario
- [ ] Se puede iniciar sesión
- [ ] Se puede acceder al formulario después de login
- [ ] Se puede cerrar sesión

¡Listo! El sistema está completamente funcional. 🎉
