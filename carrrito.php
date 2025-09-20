<?php
session_start();
header("Content-Type: application/json");

// Si no está logueado, no puede comprar
if (!isset($_SESSION['id'])) {
    echo json_encode([
        "success" => false,
        "message" => "Debes iniciar sesión para realizar la compra"
    ]);
    exit;
}

require_once "db.php"; // Conexión a la base de datos

// Recibir datos del carrito (JSON)
$input = file_get_contents("php://input");
$cart = json_decode($input, true);

if (!$cart || count($cart) === 0) {
    echo json_encode([
        "success" => false,
        "message" => "El carrito está vacío"
    ]);
    exit;
}

$id_usuario = $_SESSION['id'];
$total = 0;

try {
    foreach ($cart as $item) {
        $id_producto = intval($item['id']);
        $cantidad = intval($item['quantity']);

        // Verificar stock
        $stmt = $conexion->prepare("SELECT stock, precio FROM producto WHERE id_producto = ?");
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $result = $stmt->get_result();
        $producto = $result->fetch_assoc();

        if (!$producto) {
            echo json_encode(["success" => false, "message" => "Producto no encontrado"]);
            exit;
        }

        if ($producto['stock'] < $cantidad) {
            echo json_encode([
                "success" => false,
                "message" => "No hay suficiente stock para " . $item['name']
            ]);
            exit;
        }

        // Insertar en carrito
        $stmt = $conexion->prepare("INSERT INTO carrito (id_usuario, id_producto, cantidad) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $id_usuario, $id_producto, $cantidad);
        $stmt->execute();

        // Restar stock
        $stmt = $conexion->prepare("UPDATE producto SET stock = stock - ? WHERE id_producto = ?");
        $stmt->bind_param("ii", $cantidad, $id_producto);
        $stmt->execute();

        // Sumar al total
        $total += $producto['precio'] * $cantidad;
    }

    echo json_encode([
        "success" => true,
        "message" => "Compra realizada con éxito",
        "total" => $total
    ]);

} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Error en la compra: " . $e->getMessage()
    ]);
}
