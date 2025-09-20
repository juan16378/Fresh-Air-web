<?php
include 'db.php';

print_r($_POST); // <-- para ver qué está llegando

$hora_on = $_POST['horaEncendido'];
$hora_off = $_POST['horaApagado'];

$stmt = $conexion->prepare("INSERT INTO horarios (hora_encendido, hora_apagado) VALUES (?,?)");
$stmt->bind_param("ss", $hora_on, $hora_off);


if($stmt->execute()){
    header("Location:control.html");
    exit();
}
?> 
