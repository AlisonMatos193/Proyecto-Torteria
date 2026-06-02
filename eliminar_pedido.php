<?php
require 'conexion.php';
header('Content-Type: application/json');

$json = file_get_contents("php://input");
$datos = json_decode($json, true);

if (isset($datos['id'])) {
    try {
        $id_real = str_replace('P-', '', $datos['id']);
        // Al borrar el pedido, la base de datos borrará automáticamente los detalles (las tortas) gracias al "ON DELETE CASCADE"
        $sql = "DELETE FROM pedidos WHERE id_pedido = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([':id' => $id_real]);
        
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "mensaje" => $e->getMessage()]);
    }
}
?>