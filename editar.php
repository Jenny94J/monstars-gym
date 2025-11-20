<?php
/**
 * THE MONSTARS GYM - Editar Usuario
 */

session_start();
require_once 'conexion.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);
} else {
    // If no ID provided, redirect based on role
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: usuario_dashboard.php");
    }
    exit();
}

// Permission check: Admin can view anyone, User can only edit self
if ($_SESSION['user_role'] !== 'admin' && $_SESSION['user_id'] != $id) {
    header("Location: usuario_dashboard.php?error=No tienes permiso para ver este perfil");
    exit();
}

$mensaje = '';
$tipo_mensaje = '';
$is_admin = ($_SESSION['user_role'] === 'admin');
$is_readonly = $is_admin; // Admin is read-only

// Procesar formulario de actualización (Only if NOT admin)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_readonly) {
    $nombre_completo = trim($_POST['nombre_completo'] ?? '');
    $edad = intval($_POST['edad'] ?? 0);
    $direccion = trim($_POST['direccion'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $peso = floatval($_POST['peso'] ?? 0);
    $talla = floatval($_POST['talla'] ?? 0);
    $correo = trim($_POST['correo'] ?? '');
    $cuota = floatval($_POST['cuota'] ?? 0);

    // Validaciones básicas
    if (empty($nombre_completo) || empty($edad) || empty($direccion) || 
        empty($telefono) || empty($peso) || empty($talla) || empty($correo)) {
        $mensaje = "Todos los campos son obligatorios";
        $tipo_mensaje = "error";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Formato de correo electrónico inválido";
        $tipo_mensaje = "error";
    } else {
        // Verificar duplicados de correo (excluyendo el usuario actual)
        $stmt_check = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ? AND id != ?");
        $stmt_check->bind_param("si", $correo, $id);
        $stmt_check->execute();
        if ($stmt_check->get_result()->num_rows > 0) {
            $mensaje = "El correo electrónico ya está registrado por otro usuario";
            $tipo_mensaje = "error";
        } else {
            // Update
            $stmt = $conexion->prepare("UPDATE usuarios SET nombre_completo=?, edad=?, direccion=?, telefono=?, peso=?, talla=?, correo=?, cuota=? WHERE id=?");
            $stmt->bind_param("sissddsdi", $nombre_completo, $edad, $direccion, $telefono, $peso, $talla, $correo, $cuota, $id);

            if ($stmt->execute()) {
                $mensaje = "Perfil actualizado exitosamente";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "Error al actualizar: " . $conexion->error;
                $tipo_mensaje = "error";
            }
        }
    }
}

// Obtener datos actuales
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: " . ($is_admin ? 'admin_dashboard.php' : 'usuario_dashboard.php'));
    exit();
}

$usuario = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_readonly ? 'Ver Perfil' : 'Editar Perfil'; ?> - THE MONSTARS GYM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <img src="logo.png" alt="THE MONSTARS GYM Logo" class="logo">
                <div class="header-text">
                    <h1>THE MONSTARS GYM</h1>
                    <p><?php echo $is_readonly ? 'Detalles del Usuario' : 'Editar Mi Perfil'; ?></p>
                </div>
            </div>
        </header>
        
        <div class="card">
            <h2><?php echo $is_readonly ? 'Información del Usuario' : 'Mis Datos'; ?></h2>
            
            <?php if ($mensaje): ?>
                <div class="alert alert-<?php echo $tipo_mensaje; ?>">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <?php if ($is_readonly): ?>
                <div class="alert alert-info">
                    Modo de solo lectura. Como administrador, puedes ver los datos pero no modificarlos.
                </div>
            <?php endif; ?>

            <form method="POST" class="form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre_completo">Nombre Completo:</label>
                        <input type="text" id="nombre_completo" name="nombre_completo" value="<?php echo htmlspecialchars($usuario['nombre_completo']); ?>" required <?php echo $is_readonly ? 'readonly' : ''; ?>>
                    </div>
                    
                    <div class="form-group">
                        <label for="edad">Edad:</label>
                        <input type="number" id="edad" name="edad" value="<?php echo $usuario['edad']; ?>" required <?php echo $is_readonly ? 'readonly' : ''; ?>>
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección:</label>
                    <input type="text" id="direccion" name="direccion" value="<?php echo htmlspecialchars($usuario['direccion']); ?>" required <?php echo $is_readonly ? 'readonly' : ''; ?>>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="telefono">Teléfono:</label>
                        <input type="tel" id="telefono" name="telefono" value="<?php echo htmlspecialchars($usuario['telefono']); ?>" required <?php echo $is_readonly ? 'readonly' : ''; ?>>
                    </div>
                    
                    <div class="form-group">
                        <label for="correo">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required <?php echo $is_readonly ? 'readonly' : ''; ?>>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="peso">Peso (kg):</label>
                        <input type="number" id="peso" name="peso" value="<?php echo $usuario['peso']; ?>" required step="0.01" <?php echo $is_readonly ? 'readonly' : ''; ?>>
                    </div>
                    
                    <div class="form-group">
                        <label for="talla">Talla (m):</label>
                        <input type="number" id="talla" name="talla" value="<?php echo $usuario['talla']; ?>" required step="0.01" <?php echo $is_readonly ? 'readonly' : ''; ?>>
                    </div>
                </div>

                <div class="form-group">
                    <label for="cuota">Valor a Pagar Mensual ($):</label>
                    <input type="number" id="cuota" name="cuota" value="<?php echo $usuario['cuota']; ?>" step="0.01" <?php echo $is_readonly ? 'readonly' : ''; ?>>
                </div>

                <div class="form-actions">
                    <?php if (!$is_readonly): ?>
                        <button type="submit" class="btn btn-primary">Actualizar Datos</button>
                    <?php endif; ?>
                    <a href="<?php echo $is_admin ? 'admin_dashboard.php' : 'usuario_dashboard.php'; ?>" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
