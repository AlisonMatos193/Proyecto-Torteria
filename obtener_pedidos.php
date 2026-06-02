<?php
// Conectamos a la base de datos
require 'conexion.php';
header('Content-Type: application/json');

try {
    // 1. Consultamos todos los pedidos principales
    $sqlPedidos = "SELECT * FROM pedidos ORDER BY id_pedido ASC";
    $stmtPedidos = $conexion->query($sqlPedidos);
    $pedidos_db = $stmtPedidos->fetchAll(PDO::FETCH_ASSOC);

    $resultadoFinal = [];

    // 2. Recorremos cada pedido para buscar qué tortas y bebidas tiene adentro
    foreach ($pedidos_db as $pedido) {
        $id_pedido = $pedido['id_pedido'];

        // Hacemos un JOIN para cruzar el detalle del pedido con los nombres de los productos
        $sqlDetalle = "
            SELECT d.cantidad, d.nota_especial, pr.id_producto, pr.nombre, pr.precio 
            FROM detalle_pedidos d
            JOIN productos pr ON d.id_producto = pr.id_producto
            WHERE d.id_pedido = :id_pedido
        ";
        
        $stmtDetalle = $conexion->prepare($sqlDetalle);
        $stmtDetalle->execute([':id_pedido' => $id_pedido]);
        $detalles_db = $stmtDetalle->fetchAll(PDO::FETCH_ASSOC);

        $items_del_pedido = [];
        foreach ($detalles_db as $detalle) {
            $items_del_pedido[] = [
                "id" => $detalle['id_producto'],
                "nom" => $detalle['nombre'],
                "precio" => (float)$detalle['precio'],
                "qty" => (int)$detalle['cantidad'],
                "sin" => [], // Listo para futuras actualizaciones
                "extra" => [], // Listo para futuras actualizaciones
                "nota" => $detalle['nota_especial']
            ];
        }

        // Formateamos la hora para que se vea bonita (Ej: 01:58 pm)
        $horaBonita = date("h:i a", strtotime($pedido['fecha_hora']));

        // Armamos el paquete final idéntico a como lo entiende tu JavaScript
        $resultadoFinal[] = [
            "id" => "P-" . $pedido['id_pedido'],
            "id_real" => $pedido['id_pedido'],
            "cliente" => $pedido['cliente'],
            "tipo" => $pedido['tipo'],
            "pago" => $pedido['metodo_pago'],
            "dirInfo" => $pedido['direccion'],
            "notas" => $pedido['notas_generales'],
            "estado" => $pedido['estado'],
            "total" => (float)$pedido['total'],
            "hora" => $horaBonita,
            "items" => $items_del_pedido
        ];
    }

    // Escupimos el resultado en formato JSON para que JavaScript lo dibuje
    echo json_encode($resultadoFinal);

} catch (Exception $e) {
    echo json_encode(["error" => "Error al obtener pedidos: " . $e->getMessage()]);
}
?>