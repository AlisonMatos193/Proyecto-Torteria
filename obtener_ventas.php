<?php
require 'conexion.php';
header('Content-Type: application/json');

try {
    // Traemos todo lo que se ha vendido hoy
    $sql = "SELECT * FROM ventas ORDER BY hora DESC";
    $stmt = $conexion->query($sql);
    $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($ventas);
} catch (Exception $e) {
    echo json_encode(["error" => $e->getMessage()]);
}
?>