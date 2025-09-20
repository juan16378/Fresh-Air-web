<?php
include 'db.php'; 
$res = $conexion->query("SELECT * FROM horarios WHERE activo=1");
    $rows=[];
    while($row=$res->fetch_assoc()){$rows[]=$row;}
    header('Content-Type: application/json');
    echo json_encode($rows);
?>