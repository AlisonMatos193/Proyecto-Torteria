<?php
require 'conexion.php';
header('Content-Type: application/json');

$json = file_get_contents("php://input");
$datos = json_decode($json, true);

if ($datos && isset($datos['id']) && isset($datos['estado'])) {
    try {
        // Le quitamos el "P-" para quedarnos solo con el número de ID real
        $id_real = str_replace('P-', '', $datos['id']);
        $estado = $datos['estado'];
        $motivo = isset($datos['motivo']) ? $datos['motivo'] : null;

        // Si hay un motivo de cancelación, lo agregamos a las notas
        if ($motivo) {
            $sql = "UPDATE pedidos SET estado = :estado, notas_generales = CONCAT(IFNULL(notas_generales,''), ' | Motivo: ', :motivo) WHERE id_pedido = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':estado' => $estado, ':motivo' => $motivo, ':id' => $id_real]);
        } else {
            $sql = "UPDATE pedidos SET estado = :estado WHERE id_pedido = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':estado' => $estado, ':id' => $id_real]);
        }
        
        echo json_encode(["status" => "success"]);
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "mensaje" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "mensaje" => "Faltan datos para actualizar"]);
}
?>