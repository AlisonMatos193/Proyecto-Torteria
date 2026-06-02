<?php
require 'conexion.php';
header('Content-Type: application/json');

$json = file_get_contents("php://input");
$datos = json_decode($json, true);

if ($datos && isset($datos['id'])) {
    try {
        $conexion->beginTransaction();
        
        // Le quitamos el "P-" para obtener el número de ID
        $id_real = str_replace('P-', '', $datos['id']);

        // 1. Actualizamos los datos generales del cliente, notas y el nuevo total
        $sql = "UPDATE pedidos SET cliente = :cliente, tipo = :tipo, metodo_pago = :pago, direccion = :direccion, notas_generales = :notas, total = :total WHERE id_pedido = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':cliente' => $datos['cliente'],
            ':tipo' => $datos['tipo'],
            ':pago' => $datos['pago'],
            ':direccion' => isset($datos['dirInfo']) ? $datos['dirInfo'] : '',
            ':notas' => isset($datos['notas']) ? $datos['notas'] : '',
            ':total' => $datos['total'],
            ':id' => $id_real
        ]);

        // 2. Borramos las tortas/bebidas viejas que tenía este pedido
        $sqlDel = "DELETE FROM detalle_pedidos WHERE id_pedido = :id";
        $stmtDel = $conexion->prepare($sqlDel);
        $stmtDel->execute([':id' => $id_real]);

        // 3. Metemos las tortas/bebidas nuevas o modificadas
        $sqlDetalle = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, nota_especial) VALUES (:id_pedido, :id_producto, :cantidad, :nota)";
        $stmtDetalle = $conexion->prepare($sqlDetalle);

        foreach ($datos['items'] as $item) {
            $stmtDetalle->execute([
                ':id_pedido' => $id_real,
                ':id_producto' => $item['id'],
                ':cantidad' => $item['qty'],
                ':nota' => isset($item['nota']) ? $item['nota'] : ''
            ]);
        }

        $conexion->commit();
        echo json_encode(["status" => "success"]);
        
    } catch (Exception $e) {
        $conexion->rollBack();
        echo json_encode(["status" => "error", "mensaje" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "mensaje" => "Datos incompletos"]);
}
?>