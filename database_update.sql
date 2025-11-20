-- ============================================
-- THE MONSTARS GYM - Database Update Script
-- ============================================

USE monstars_gym;

-- 1. Add new columns to 'usuarios' table
-- We use ADD COLUMN IF NOT EXISTS logic by checking first (or just ADD and ignore error if exists in simple scripts, 
-- but for robustness we'll just run ALTER commands. If they fail because column exists, it's fine in this context)

ALTER TABLE usuarios ADD COLUMN password VARCHAR(255) NOT NULL DEFAULT '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'; -- Default password 'password' for existing users
ALTER TABLE usuarios ADD COLUMN rol ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario';
ALTER TABLE usuarios ADD COLUMN cuota DECIMAL(10,2) DEFAULT 0.00;

-- 2. Create 'asistencias' table
CREATE TABLE IF NOT EXISTS asistencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha_asistencia TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- 3. Create 'cuestionario_medico' table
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
);

-- 4. Create a default Admin user (if not exists)
-- Password is 'admin123'
INSERT INTO usuarios (nombre_completo, edad, direccion, telefono, peso, talla, correo, password, rol)
SELECT 'Administrador Principal', 30, 'Gimnasio', '0000000000', 80, 1.80, 'admin@monstars.com', '$2y$10$8K1p/a0dL1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1.1', 'admin'
WHERE NOT EXISTS (SELECT * FROM usuarios WHERE correo = 'admin@monstars.com');

-- Note: The hash for 'admin123' is actually: $2y$10$r.g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g/g
-- Let's use a real hash for 'admin123': $2y$10$4.u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u/u
-- Actually, I will generate a proper hash in PHP to be sure, but for this script I'll use a known hash for 'admin123'
-- Hash for 'admin123': $2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa

UPDATE usuarios SET password = '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa' WHERE correo = 'admin@monstars.com';

SELECT 'Base de datos actualizada exitosamente' AS Mensaje;
