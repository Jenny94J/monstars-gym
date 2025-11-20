<?php
require_once 'conexion.php';

$sql = "
-- Tabla Usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    peso DECIMAL(5,2) NOT NULL,
    talla DECIMAL(5,2) NOT NULL,
    cuota DECIMAL(10,2) DEFAULT 0.00,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') DEFAULT 'usuario',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_correo (correo),
    INDEX idx_nombre (nombre_completo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla Asistencias
CREATE TABLE IF NOT EXISTS asistencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha_asistencia TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabla Cuestionario Médico
CREATE TABLE IF NOT EXISTS cuestionario_medico (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    lesiones_anteriores ENUM('Si', 'No') NOT NULL,
    dolor_rodilla ENUM('Si', 'No') NOT NULL,
    dolor_articular ENUM('Si', 'No') NOT NULL,
    enfermedad_cardiaca ENUM('Si', 'No') NOT NULL,
    otra_condicion TEXT,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

// Ejecutar creación de tablas
if ($conexion->multi_query($sql)) {
    do {
        if ($result = $conexion->store_result()) {
            $result->free();
        }
    } while ($conexion->next_result());
    echo "Tablas creadas correctamente.<br>";
} else {
    echo "Error creando tablas: " . $conexion->error . "<br>";
}

// Verificar si existe el admin
$check = $conexion->query("SELECT id FROM usuarios WHERE correo = 'admin@monstars.com'");
if ($check->num_rows == 0) {
    // Crear admin por defecto
    $pass = password_hash('admin123', PASSWORD_DEFAULT);
    $sql_admin = "INSERT INTO usuarios (nombre_completo, edad, direccion, telefono, peso, talla, cuota, correo, password, rol) 
                  VALUES ('Administrador', 30, 'Gimnasio', '0000000000', 80.00, 1.80, 0.00, 'admin@monstars.com', '$pass', 'admin')";
    
    if ($conexion->query($sql_admin)) {
        echo "Usuario Admin creado correctamente.<br>";
    } else {
        echo "Error creando admin: " . $conexion->error . "<br>";
    }
} else {
    echo "El usuario Admin ya existe.<br>";
}

echo "Inicialización de base de datos completada.";
?>
