<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lesiones = $_POST['lesiones_anteriores'];
    $rodilla = $_POST['dolor_rodilla'];
    $articular = $_POST['dolor_articular'];
    $cardiaca = $_POST['enfermedad_cardiaca'];
    $otra = trim($_POST['otra_condicion']);

    // Check if exists
    $check = $conexion->prepare("SELECT id FROM cuestionario_medico WHERE usuario_id = ?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Update
        $stmt = $conexion->prepare("UPDATE cuestionario_medico SET lesiones_anteriores=?, dolor_rodilla=?, dolor_articular=?, enfermedad_cardiaca=?, otra_condicion=? WHERE usuario_id=?");
        $stmt->bind_param("sssssi", $lesiones, $rodilla, $articular, $cardiaca, $otra, $user_id);
    } else {
        // Insert
        $stmt = $conexion->prepare("INSERT INTO cuestionario_medico (usuario_id, lesiones_anteriores, dolor_rodilla, dolor_articular, enfermedad_cardiaca, otra_condicion) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user_id, $lesiones, $rodilla, $articular, $cardiaca, $otra);
    }

    if ($stmt->execute()) {
        $message = "Cuestionario guardado exitosamente.";
    } else {
        $message = "Error al guardar: " . $conexion->error;
    }
}

// Fetch current data
$stmt = $conexion->prepare("SELECT * FROM cuestionario_medico WHERE usuario_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cuestionario Médico - THE MONSTARS GYM</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <img src="logo.png" alt="THE MONSTARS GYM Logo" class="logo">
                <div class="header-text">
                    <h1>THE MONSTARS GYM</h1>
                    <p>Cuestionario Médico</p>
                </div>
            </div>
        </header>

        <div class="card">
            <h2>Ficha Médica</h2>
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="POST" class="form">
                <div class="form-group">
                    <label>¿Ha tenido lesiones anteriores?</label>
                    <select name="lesiones_anteriores" required>
                        <option value="No" <?php echo ($data['lesiones_anteriores'] ?? '') === 'No' ? 'selected' : ''; ?>>No</option>
                        <option value="Si" <?php echo ($data['lesiones_anteriores'] ?? '') === 'Si' ? 'selected' : ''; ?>>Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>¿Tiene dolor de rodilla?</label>
                    <select name="dolor_rodilla" required>
                        <option value="No" <?php echo ($data['dolor_rodilla'] ?? '') === 'No' ? 'selected' : ''; ?>>No</option>
                        <option value="Si" <?php echo ($data['dolor_rodilla'] ?? '') === 'Si' ? 'selected' : ''; ?>>Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>¿Tiene dolor articular?</label>
                    <select name="dolor_articular" required>
                        <option value="No" <?php echo ($data['dolor_articular'] ?? '') === 'No' ? 'selected' : ''; ?>>No</option>
                        <option value="Si" <?php echo ($data['dolor_articular'] ?? '') === 'Si' ? 'selected' : ''; ?>>Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>¿Sufre de alguna enfermedad cardíaca?</label>
                    <select name="enfermedad_cardiaca" required>
                        <option value="No" <?php echo ($data['enfermedad_cardiaca'] ?? '') === 'No' ? 'selected' : ''; ?>>No</option>
                        <option value="Si" <?php echo ($data['enfermedad_cardiaca'] ?? '') === 'Si' ? 'selected' : ''; ?>>Sí</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>¿Padece alguna otra condición médica? (Detalles)</label>
                    <textarea name="otra_condicion" rows="4"><?php echo htmlspecialchars($data['otra_condicion'] ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar Cuestionario</button>
                    <a href="usuario_dashboard.php" class="btn btn-secondary">Volver</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
