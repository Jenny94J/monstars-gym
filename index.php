<?php
session_start();
require_once 'conexion.php';

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: usuario_dashboard.php");
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($correo) || empty($password)) {
        $error = 'Por favor ingrese correo y contraseña';
    } else {
        $stmt = $conexion->prepare("SELECT id, nombre_completo, password, rol FROM usuarios WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                // Password correct, start session
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['nombre_completo'];
                $_SESSION['user_role'] = $row['rol'];

                if ($row['rol'] === 'admin') {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: usuario_dashboard.php");
                }
                exit();
            } else {
                $error = 'Contraseña incorrecta';
            }
        } else {
            $error = 'Usuario no encontrado';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - THE MONSTARS GYM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container login-container">
        <header class="header">
            <div class="header-content">
                <img src="logo.png" alt="THE MONSTARS GYM Logo" class="logo">
                <div class="header-text">
                    <h1>THE MONSTARS GYM</h1>
                    <p class="lema">"Las excusas no te llevan a ningun lado, eres un TRIUNFADOR y lucha por tus SUEÑOS"</p>
                    <p class="contacto">DIRECCION: Turubamba Bajo, calle Bordón y Oe28 </p>
                    <p class="contacto"> CELULAR: 0983087779</p>
                </div>
            </div>
        </header>

        <div class="card login-card">
            <h2>Iniciar Sesión</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="index.php" class="form">
                <div class="form-group">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" id="correo" name="correo" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Ingresar</button>
            </form>
            <p style="margin-top: 20px; text-align: center;">
                ¿No tienes cuenta? <a href="registro.php" style="color: var(--primary-color);">Regístrate aquí</a>
            </p>
        </div>
    </div>
</body>
</html>
