<?php
include 'db.php';

// Nuevo correo y clave del admin
$admin_email = "admin@correo.com";
$nueva_clave = "Admin#2025!"; // <-- Aquí defines la contraseña real
$hash = password_hash($nueva_clave, PASSWORD_DEFAULT);

// Actualiza el admin
$stmt = $conexion->prepare("UPDATE usuarios SET contrasena = ? WHERE correo = ?");
$stmt->bind_param("ss", $hash, $admin_email);

if ($stmt->execute()) {
    echo "✅ Contraseña del admin actualizada. 
          Ahora puedes iniciar sesión con:<br>
          Usuario: $admin_email<br>
          Contraseña: $nueva_clave";
} else {
    echo "❌ Error: " . $conexion->error;
}

$stmt->close();
$conexion->close();
?>