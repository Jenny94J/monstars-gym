<?php
/**
 * THE MONSTARS GYM - Eliminar Usuario
 * 
 * Este archivo procesa la eliminación de usuarios
 */

session_start();
require_once 'conexion.php';

// Only admin can delete
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Verificar que se recibió el ID por GET
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    
    $id = intval($_GET['id']);
    
    // Preparar la consulta de eliminación
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    
    if ($stmt === false) {
        header("Location: admin_dashboard.php?error=Error al preparar la consulta de eliminación");
        exit();
    }
    
    // Vincular parámetro
    $stmt->bind_param("i", $id);
    
    // Ejecutar la consulta
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $stmt->close();
            $conexion->close();
            header("Location: admin_dashboard.php?success=Usuario eliminado exitosamente");
            exit();
        } else {
            $stmt->close();
            $conexion->close();
            header("Location: admin_dashboard.php?error=Usuario no encontrado");
            exit();
        }
    } else {
        $stmt->close();
        $conexion->close();
        header("Location: admin_dashboard.php?error=Error al eliminar el usuario");
        exit();
    }
    
} else {
    header("Location: admin_dashboard.php?error=ID de usuario inválido");
    exit();
}
?>
