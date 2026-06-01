# 📊 TABLAS Y CONFIGURACIÓN - GUÍA RÁPIDA

## 🎯 LO ESENCIAL EN 1 MINUTO

Tu proyecto usa **2 tablas**:
- `usuarios` → Guarda usuarios registrados
- `datos` → Guarda formularios enviados

---

## ⚡ PASO 1: CREAR LAS TABLAS (HAZLO PRIMERO)

### Copia este SQL completo en phpMyAdmin:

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

INSERT INTO usuarios (usuario, correo, password, tipo) 
VALUES ('admin', 'admin@example.com', 'admin123', 'admin');
```

---

## 📍 UBICACIÓN DE LOS NOMBRES DE TABLAS EN EL CÓDIGO

| Archivo | Línea | Tabla Usada | Acción |
|---------|-------|------------|--------|
| `auth/auth.php` | 33 | `usuarios` | Buscar usuario para login |
| `auth/registro.php` | 35, 52 | `usuarios` | Verificar e insertar nuevo usuario |
| `cliente/Datos.php` | 35 | `datos` | Guardar formulario |
| `admin/admin_dashboard.php` | 14 | `datos` | Mostrar todos los formularios |
| `admin/eliminar_registro.php` | 16 | `datos` | Eliminar un formulario |

---

## 🔄 FLUJO DEL SISTEMA

```
1. Usuario abre: http://localhost/formulario/auth/login.php
   ↓
2. Elige: Registrarse o Iniciar Sesión
   ↓
3. Si Registra → Se inserta en tabla "usuarios"
   ↓
4. Si Login → Se verifica en tabla "usuarios"
   ↓
5. Si es CLIENTE → Va a formulario (index.html)
   Si es ADMIN → Va a panel admin (admin_dashboard.php)
   ↓
6. Cliente llena formulario → Se guarda en tabla "datos"
   ↓
7. Admin ve dashboard → Lee tabla "datos" y muestra registros
```

---

## ✅ CREDENCIALES DE PRUEBA

**Admin por defecto** (creado al ejecutar el SQL):
- Usuario: `admin`
- Contraseña: `admin123`
- Tipo: `Administrador`

---

## 🎯 CAMBIAR NOMBRES DE TABLAS (Opcional)

Si quieres usar otros nombres, necesitas:

### 1. Cambiar en la Base de Datos
Renombra las tablas en phpMyAdmin

### 2. Cambiar en TODOS los archivos:

**En `auth/auth.php`:**
```php
// Cambiar:
$sql = "SELECT * FROM usuarios WHERE usuario = ? AND tipo = ?";
// Por:
$sql = "SELECT * FROM nuevo_nombre_usuarios WHERE usuario = ? AND tipo = ?";
```

**En `auth/registro.php`:**
```php
// Cambiar:
$sql_verificar = "SELECT id FROM usuarios WHERE usuario = ? OR correo = ?";
$sql_insertar = "INSERT INTO usuarios (usuario, correo, password, tipo, fecha_registro) VALUES (?, ?, ?, ?, NOW())";
// Por:
$sql_verificar = "SELECT id FROM nuevo_nombre_usuarios WHERE usuario = ? OR correo = ?";
$sql_insertar = "INSERT INTO nuevo_nombre_usuarios (usuario, correo, password, tipo, fecha_registro) VALUES (?, ?, ?, ?, NOW())";
```

**En `cliente/Datos.php`:**
```php
// Cambiar:
$sql = "INSERT INTO datos (Nombre, Correo, Contrasena, Edad, usuario_id, fecha_creacion) VALUES (?, ?, ?, ?, ?, NOW())";
// Por:
$sql = "INSERT INTO nuevo_nombre_datos (Nombre, Correo, Contrasena, Edad, usuario_id, fecha_creacion) VALUES (?, ?, ?, ?, ?, NOW())";
```

**En `admin/admin_dashboard.php`:**
```php
// Cambiar:
$sql = "SELECT * FROM `datos` ORDER BY fecha_creacion DESC";
// Por:
$sql = "SELECT * FROM `nuevo_nombre_datos` ORDER BY fecha_creacion DESC";
```

**En `admin/eliminar_registro.php`:**
```php
// Cambiar:
$sql = "DELETE FROM datos WHERE id = ?";
// Por:
$sql = "DELETE FROM nuevo_nombre_datos WHERE id = ?";
```

---

## ⚠️ IMPORTANTE

- **Los archivos PHP ya están listos**, solo necesitas ejecutar el SQL
- **No cambies los nombres de columnas** (Nombre, Correo, etc.), el código depende de ellos
- **Las contraseñas se guardan en texto plano** (para producción, usa `password_hash()`)
- **Siempre usa consultas preparadas** (el código ya lo hace con `bind_param`)

---

## 🚀 CHECKLIST FINAL

- [ ] Ejecuté el SQL en phpMyAdmin
- [ ] Entré con admin/admin123
- [ ] Creé una cuenta cliente
- [ ] Llené el formulario
- [ ] Vi el registro en el panel admin
- [ ] ¡Sistema funcionando! ✅
