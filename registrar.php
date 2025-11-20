<?php
/**
 * THE MONSTARS GYM - Registro de Usuarios
 * 
 * Este archivo procesa el formulario de registro de nuevos usuarios
 */

require_once 'conexion.php';

// Verificar que se recibió una petición POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Obtener y limpiar datos del formulario
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $edad = intval($_POST['edad'] ?? 0);
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $peso = floatval($_POST['peso'] ?? 0);
    $talla = floatval($_POST['talla'] ?? 0);
    $cuota = floatval($_POST['cuota'] ?? 0); // New field
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validar que todos los campos estén completos
    if (empty($nombre_completo) || empty($edad) || empty($direccion) || 
        empty($telefono) || empty($peso) || empty($talla) || empty($cuota) || empty($correo) || empty($password)) {
        header("Location: registro.php?error=Todos los campos son obligatorios");
        exit();
    }
    
    // Validar formato de correo electrónico
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        header("Location: registro.php?error=Formato de correo electrónico inválido");
        exit();
    }
    
    // Validar edad (debe ser mayor a 0 y menor a 120)
    if ($edad <= 0 || $edad > 120) {
        header("Location: registro.php?error=La edad debe estar entre 1 y 120 años");
        exit();
    }
    
    // Validar peso, talla y cuota
    if ($peso <= 0 || $talla <= 0 || $cuota < 0) {
        header("Location: registro.php?error=Peso, talla y cuota deben ser valores positivos");
        exit();
    }
    
    // Verificar si el correo ya existe
    $stmt_check = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
    $stmt_check->bind_param("s", $correo);
    $stmt_check->execute();
    $stmt_check->store_result();
    
    if ($stmt_check->num_rows > 0) {
        $stmt_check->close();
        header("Location: registro.php?error=El correo electrónico ya está registrado");
        exit();
    }
    $stmt_check->close();
    
    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $rol = 'usuario'; // Default role
    
    // Preparar la consulta SQL con prepared statement
    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, edad, direccion, telefono, peso, talla, cuota, correo, password, rol) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt === false) {
        header("Location: registro.php?error=Error al preparar la consulta");
        exit();
    }
    
    // Vincular parámetros
    $stmt->bind_param("sissdddsss", $nombre_completo, $edad, $direccion, $telefono, $peso, $talla, $cuota, $correo, $password_hash, $rol);
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        $stmt->close();
        $conexion->close();
        // Redirect to login page with success message
        header("Location: index.php?success=Usuario registrado exitosamente. Por favor inicie sesión.");
        exit();
    } else {
        $stmt->close();
        $conexion->close();
        header("Location: registro.php?error=Error al registrar el usuario: " . $conexion->error);
        exit();
    }
    
} else {
    // Si no es POST, redirigir al registro
    header("Location: registro.php");
    exit();
}
?>
