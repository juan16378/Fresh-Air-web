<?php
include 'db.php';
session_start();

// ✅ Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    die("Error: No has iniciado sesión.");
}

$conexion = new mysqli($host, $user, $pass, $db);

// 🚨 Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// 📌 Recibir datos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $horaEncendido = $_POST['horaEncendido'] ?? null;
    $horaApagado   = $_POST['horaApagado'] ?? null;
    $usuario_id    = $_SESSION['usuario_id'];

    if ($horaEncendido && $horaApagado) {
        // ✅ Insertar en la tabla horarios
        $stmt = $conexion->prepare("INSERT INTO horarios (usuario_id, hora_encendido, hora_apagado) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $usuario_id, $horaEncendido, $horaApagado);

        if ($stmt->execute()) {
            echo "✅ Horario guardado correctamente";
        } else {
            echo "❌ Error al guardar: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠️ Debes ingresar ambas horas.";
    }
}

$conexion->close();
?>
