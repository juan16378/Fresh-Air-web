<?php
include 'db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Solo procesar si se envió el formulario con POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifica que las claves existen
    $nombre     = isset($_POST["nombre"]) ? $_POST["nombre"] : '';
    $apellido   = isset($_POST["apellido"]) ? $_POST["apellido"] : '';
    $correo     = isset($_POST["correo"]) ? $_POST["correo"] : '';
    $contrasena = isset($_POST["contrasena"]) ? $_POST["contrasena"] : '';

    if (!empty($nombre) && !empty($apellido) && !empty($correo) && !empty($contrasena)) {
        
        if ($conexion->connect_error) {
            die("Conexión fallida: " . $conexion->connect_error);
        }

        // Hashear la contraseña antes de guardar
        $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);

        $sql = "INSERT INTO usuarios (nombre, apellido, correo, contrasena) VALUES (?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $apellido, $correo, $contrasenaHash);

        if ($stmt->execute()) {
            // ✅ Mensaje y redirección al login
            echo "<script>
                    alert('Registro exitoso. Ahora inicia sesión.');
                    window.location.href = 'ventiladoregistro.php';
                  </script>";
        } else {
            echo "Error al registrar: " . $conexion->error;
        }

        $stmt->close();
        $conexion->close();
    } else {
        echo "Faltan datos del formulario.";
    }
} else {
    echo "No se ha enviado el formulario.";
}
?>
