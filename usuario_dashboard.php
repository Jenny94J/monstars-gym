<?php
session_start();
require_once 'conexion.php';

// Check if user is logged in and is 'usuario'
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'usuario') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user data
$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Get attendance count for this month
$stmt_attendance = $conexion->prepare("SELECT COUNT(*) as total FROM asistencias WHERE usuario_id = ? AND MONTH(fecha_asistencia) = MONTH(CURRENT_DATE()) AND YEAR(fecha_asistencia) = YEAR(CURRENT_DATE())");
$stmt_attendance->bind_param("i", $user_id);
$stmt_attendance->execute();
$result_attendance = $stmt_attendance->get_result();
$attendance_count = $result_attendance->fetch_assoc()['total'];

// Check if questionnaire is filled
$stmt_quest = $conexion->prepare("SELECT id FROM cuestionario_medico WHERE usuario_id = ?");
$stmt_quest->bind_param("i", $user_id);
$stmt_quest->execute();
$quest_filled = $stmt_quest->get_result()->num_rows > 0;

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - THE MONSTARS GYM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <img src="logo.png" alt="THE MONSTARS GYM Logo" class="logo">
                <div class="header-text">
                    <h1>THE MONSTARS GYM</h1>
                    <p>Panel de Usuario</p>
                </div>
            </div>
        </header>

        <div class="nav-bar">
            <div class="user-info">
                Hola, <?php echo htmlspecialchars($user['nombre_completo']); ?>
            </div>
            <div class="nav-links">
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>Asistencias este Mes</h3>
                <div class="number"><?php echo $attendance_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Cuota Mensual</h3>
                <div class="number">$<?php echo number_format($user['cuota'], 2); ?></div>
            </div>
        </div>

        <div class="card">
            <h2>Registrar Asistencia</h2>
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
            <?php endif; ?>
            <form action="asistencia.php" method="POST">
                <button type="submit" class="btn btn-attendance">📍 Marcar Asistencia de Hoy</button>
            </form>
        </div>

        <div class="card">
            <h2>Mis Datos</h2>
            <div class="form-row">
                <div class="form-group">
                    <label>Nombre:</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['nombre_completo']); ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Correo:</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['correo']); ?>" readonly>
                </div>
            </div>
            <div class="form-actions" style="margin-top: 20px;">
                <a href="editar.php?id=<?php echo $user['id']; ?>" class="btn btn-primary">Editar Mis Datos</a>
                <a href="cuestionario.php" class="btn btn-secondary">
                    <?php echo $quest_filled ? 'Ver/Editar Cuestionario Médico' : 'Llenar Cuestionario Médico'; ?>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
