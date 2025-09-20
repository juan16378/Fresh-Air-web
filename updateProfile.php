<?php
    session_start ();
    include 'db.php';

    // Recibir datos del formulario
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    
    // Actualizar en la base de datos
    $idUsuario = $_SESSION['id'];

    $sql = "UPDATE usuarios SET nombre=?, correo=? WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sss", $nombre, $correo, $idUsuario);

    if ($stmt->execute()) {
        // Actualizar sesión
        $_SESSION['nombre'] = $nombre;
        $_SESSION['correo'] = $correo;

        header("Location: perfil.php");
        exit;
    } else {
        echo "Error al actualizar perfil: " . $conexion->error;
    }
