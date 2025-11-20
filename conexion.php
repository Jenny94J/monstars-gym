<?php
/**
 * THE MONSTARS GYM - Archivo de Conexión a Base de Datos
 * 
 * Este archivo establece la conexión con la base de datos MySQL
 * usando MySQLi con manejo de errores
 */

// Configuración de la base de datos (Soporte para Docker y XAMPP)
$servidor = getenv('DB_HOST') ?: "localhost";
$usuario = getenv('DB_USER') ?: "root";
$password = getenv('DB_PASS') ?: "";
$base_datos = getenv('DB_NAME') ?: "monstars_gym";

// Crear conexión
$conexion = new mysqli($servidor, $usuario, $password, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer charset UTF-8 para caracteres especiales
$conexion->set_charset("utf8mb4");

// Opcional: Configurar zona horaria
date_default_timezone_set('America/Bogota');

?>
