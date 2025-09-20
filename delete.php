<?php
session_start();
include 'db.php';

// Verificamos si el usuario está logueado
if (!isset($_SESSION['id'])) {
    die("Acceso denegado");
}

$id_usuario = $_SESSION['id'];

// Preparamos la consulta segura
$stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $id_usuario);

if ($stmt->execute()) {
    // Cerramos sesión al borrar cuenta
    session_destroy();
    header("Location: ventiladoregistro.php");
    exit();
} else {
    echo "Error al eliminar cuenta: " . $stmt->error;
}
?>
