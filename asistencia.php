<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if already attended today
$stmt = $conexion->prepare("SELECT id FROM asistencias WHERE usuario_id = ? AND DATE(fecha_asistencia) = CURDATE()");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header("Location: usuario_dashboard.php?msg=Ya has registrado tu asistencia hoy.");
} else {
    $stmt_insert = $conexion->prepare("INSERT INTO asistencias (usuario_id) VALUES (?)");
    $stmt_insert->bind_param("i", $user_id);
    if ($stmt_insert->execute()) {
        header("Location: usuario_dashboard.php?msg=Asistencia registrada correctamente.");
    } else {
        header("Location: usuario_dashboard.php?msg=Error al registrar asistencia.");
    }
}
?>
