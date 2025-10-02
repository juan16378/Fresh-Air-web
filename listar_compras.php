<?php
session_start();
include 'db.php'; // Conexión al archivo que conecta la base de datos

if (!isset($_SESSION['id'])) {
    echo json_encode([]); // No hay usuario logueado
    exit;
}

$usuario_id = $_SESSION['id'];

// Consulta a la base de datos
$sql = "SELECT p.nombre, c.cantidad, p.precio, c.fecha_agregado AS fecha 
        FROM carrito c 
        INNER JOIN producto p ON c.id_producto = p.id_producto 
        WHERE c.id_usuario = ?
        ORDER BY c.fecha_agregado DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

$compras = [];
while($row = $result->fetch_assoc()){
    $compras[] = $row;
}

// Devuelve JSON
header('Content-Type: application/json');
echo json_encode($compras);
?>
