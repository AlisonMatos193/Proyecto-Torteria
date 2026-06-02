<?php
require 'conexion.php'; 
header('Content-Type: application/json');

$json = file_get_contents("php://input");
$datos = json_decode($json, true);

if ($datos) {
    try {
        $conexion->beginTransaction();

        // 1. Guardamos el Pedido en la tabla 'pedidos'
        $sql = "INSERT INTO pedidos (cliente, tipo, metodo_pago, direccion, notas_generales, total, estado) 
                VALUES (:cliente, :tipo, :pago, :direccion, :notas, :total, 'recibido')";
        
        $stmt = $conexion->prepare($sql);
        $stmt->execute([
            ':cliente'   => $datos['cliente'],
            ':tipo'      => $datos['tipo'],
            ':pago'      => $datos['pago'],
            ':direccion' => isset($datos['dirInfo']) ? $datos['dirInfo'] : '',
            ':notas'     => isset($datos['notas']) ? $datos['notas'] : '',
            ':total'     => $datos['total']
        ]);

        $id_pedido_db = $conexion->lastInsertId();

        // 2. Guardamos los detalles en 'detalle_pedidos'
        $sqlDetalle = "INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, nota_especial) 
                       VALUES (:id_pedido, :id_producto, :cantidad, :nota)";
        $stmtDetalle = $conexion->prepare($sqlDetalle);

        foreach ($datos['items'] as $item) {
            $stmtDetalle->execute([
                ':id_pedido'   => $id_pedido_db,
                ':id_producto' => $item['id'],
                ':cantidad'    => $item['qty'],
                ':nota'        => isset($item['nota']) ? $item['nota'] : ''
            ]);
        }

        // 3. NUEVO: Registramos la VENTA en la tabla 'ventas' para la Administradora
        // Asumiendo que tu tabla 'ventas' tiene estas columnas. Si se llaman diferente, avísame.
        $sqlVenta = "INSERT INTO ventas (folio, items, metodo, total, hora) 
                     VALUES (:folio, :items, :metodo, :total, NOW())";
        $stmtVenta = $conexion->prepare($sqlVenta);
        
        // Creamos una descripción breve de los productos
        $desc = "";
        foreach($datos['items'] as $i) { $desc .= $i['nom'] . " x" . $i['qty'] . ", "; }
        
        $stmtVenta->execute([
            ':folio'  => "V-" . $id_pedido_db,
            ':items'  => rtrim($desc, ", "),
            ':metodo' => $datos['pago'],
            ':total'  => $datos['total']
        ]);

        $conexion->commit();
        
        echo json_encode(["status" => "success", "id_real" => $id_pedido_db]);

    } catch (Exception $e) {
        $conexion->rollBack();
        echo json_encode(["status" => "error", "mensaje" => $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "mensaje" => "No datos"]);
}
?>