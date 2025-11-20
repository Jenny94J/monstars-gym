# THE MONSTARS GYM - Sistema de Gestión de Usuarios

Sistema web completo desarrollado en PHP y MySQL para gestionar los registros de usuarios del gimnasio THE MONSTARS GYM.

## 🎯 Características

- ✅ **Roles de Usuario**: Administrador y Usuario
- ✅ **Autenticación Segura**: Login y registro con contraseñas encriptadas
- ✅ **Panel de Administrador**: Gestión total de usuarios, estadísticas y cuotas
- ✅ **Panel de Usuario**: Perfil personal, asistencia y cuestionario médico
- ✅ **Control de Asistencia**: Registro diario de asistencia
- ✅ **Ficha Médica**: Cuestionario de salud digital
- ✅ **Diseño Responsive**: Funciona en dispositivos móviles y desktop

## 📋 Requisitos

- XAMPP (Apache + MySQL + PHP)
- Navegador web moderno
- PHP 7.4 o superior
- MySQL 5.7 o superior

## 🚀 Instalación

### 1. Instalar XAMPP
Si aún no tienes XAMPP instalado, descárgalo desde [https://www.apachefriends.org](https://www.apachefriends.org)

### 2. Copiar Archivos
Los archivos ya están ubicados en: `c:\xampp\htdocs\Aplicacion Gym\`

### 3. Base de Datos
Si es una instalación nueva, importa `database.sql`.
Si es una actualización, ejecuta `database_update.sql`.

### 4. Credenciales por Defecto
**Administrador:**
- Correo: `admin@monstars.com`
- Contraseña: `admin123`

## 📁 Estructura de Archivos

```
Aplicacion Gym/
│
├── index.php              # Página de Login
├── registro.php           # Página de Registro de Usuarios
├── admin_dashboard.php    # Panel de Control (Admin)
├── usuario_dashboard.php  # Panel de Usuario
├── cuestionario.php       # Formulario Médico
├── asistencia.php         # Lógica de Asistencia
├── conexion.php           # Conexión a BD
├── registrar.php          # Procesa registros

├── logout.php             # Cerrar sesión
├── editar.php             # Editar perfil
├── eliminar.php           # Eliminar usuario (Admin)
├── styles.css             # Estilos CSS
└── database.sql           # Script SQL
```

## 🎨 Funcionalidades por Rol

### 👑 Administrador
- Ver todos los usuarios registrados
- Ver estadísticas (total usuarios, ingresos)
- Editar cualquier perfil y asignar cuotas
- Eliminar usuarios
- Ver quién ha asistido (próximamente)

### 👤 Usuario
- Registrarse y crear cuenta
- Iniciar sesión
- Ver su propia información y cuota
- Registrar asistencia diaria
- Llenar y actualizar cuestionario médico

## 🔒 Seguridad
- **Contraseñas**: Hash con `password_hash()` (Bcrypt)
- **Sesiones**: Control de acceso basado en roles
- **Prepared Statements**: Previene inyección SQL
- **Validación**: Server-side y Client-side

## 🎯 Uso

1. **Login**: Ingresa con tu correo y contraseña.
2. **Registro**: Si eres nuevo, usa el enlace de registro.
3. **Admin**: Gestiona el gimnasio desde el panel principal.
4. **Usuario**: Marca tu asistencia y mantén tu ficha médica al día.

## 👨‍💻 Soporte
Para soporte o preguntas sobre el sistema, contacta al administrador del gimnasio.

---
**THE MONSTARS GYM** - Sistema de Gestión de Usuarios v2.0
