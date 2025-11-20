<?php
session_start();
require_once 'conexion.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Get stats
$result_count = $conexion->query("SELECT COUNT(*) as total FROM usuarios WHERE rol = 'usuario'");
$row_count = $result_count->fetch_assoc();
$total_usuarios = $row_count['total'];

// Get total income (sum of quotas)
$result_income = $conexion->query("SELECT SUM(cuota) as total FROM usuarios");
$row_income = $result_income->fetch_assoc();
$total_ingresos = $row_income['total'] ?? 0;

// Get users for table
$sql = "SELECT * FROM usuarios WHERE rol = 'usuario' ORDER BY fecha_registro DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - THE MONSTARS GYM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <img src="logo.png" alt="THE MONSTARS GYM Logo" class="logo">
                <div class="header-text">
                    <h1>THE MONSTARS GYM</h1>
                    <p>Panel de Administración</p>
                </div>
            </div>
        </header>

        <div class="nav-bar">
            <div class="user-info">
                Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?> (Admin)
            </div>
            <div class="nav-links">
                <a href="logout.php">Cerrar Sesión</a>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="stat-card">
                <h3>Usuarios Registrados</h3>
                <div class="number"><?php echo $total_usuarios; ?></div>
            </div>
            <div class="stat-card">
                <h3>Ingresos Mensuales</h3>
                <div class="number">$<?php echo number_format($total_ingresos, 2); ?></div>
            </div>
        </div>

        <div class="card">
            <h2>Gestión de Usuarios</h2>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <?php if ($resultado->num_rows > 0): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Edad</th>
                                <th>Teléfono</th>
                                <th>Peso (kg)</th>
                                <th>Talla (m)</th>
                                <th>Cuota</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $resultado->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['nombre_completo']); ?></td>
                                    <td><?php echo $row['edad']; ?></td>
                                    <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                                    <td><?php echo $row['peso']; ?></td>
                                    <td><?php echo $row['talla']; ?></td>
                                    <td>$<?php echo number_format($row['cuota'], 2); ?></td>
                                    <td class="actions">
                                        <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-edit" title="Ver Detalles">👁️</a>
                                        <a href="eliminar.php?id=<?php echo $row['id']; ?>" class="btn btn-delete" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este usuario?');">🗑️</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-state">
                        <p>👥</p>
                        <p>No hay usuarios registrados aún.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
