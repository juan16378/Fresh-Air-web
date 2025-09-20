<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['password']) || empty($_POST['password'])) {
        die("No se envió la contraseña.");
    }

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $id = $_SESSION['id']; // este 'id' debe existir en la sesión al iniciar sesión

    $stmt = $conexion->prepare("UPDATE usuarios SET contrasena=? WHERE id=?");
    $stmt->bind_param("si", $password, $id);

    if ($stmt->execute()) {
        header("Location: perfil.php?msg=Contraseña cambiada");
        exit;
    } else {
        echo "Error al cambiar contraseña: " . $stmt->error;
    }
}
?>
