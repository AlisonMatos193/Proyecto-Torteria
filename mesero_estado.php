<?php
session_start();
require 'conexion.php';

// Validamos que solo el Mesero (o el Admin) pueda entrar
if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] != 'Mesero' && $_SESSION['rol'] != 'Admin')) {
    header("Location: panel.php");
    exit;
}

// Consultamos todas las órdenes que no han sido entregadas aún
$consulta = $conexion->query("SELECT * FROM pedidos WHERE estado IN ('Pendiente', 'Preparando', 'Listo') ORDER BY fecha_hora DESC");
$pedidos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mesero - Estado de Órdenes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .tarjeta-orden {
            background-color: #1e1e1e;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        /* Colores dinámicos dependiendo del estado de la orden */
        .estado-Pendiente { color: #ff4d4d; border-right: 5px solid #ff4d4d; } /* Rojo */
        .estado-Preparando { color: #f39c12; border-right: 5px solid #f39c12; } /* Naranja */
        .estado-Listo { color: #2ecc71; border-right: 5px solid #2ecc71; } /* Verde */
    </style>
</head>
<body style="background-color: #121212; color: #e0e0e0; padding: 20px;">

    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Monitoreo de Órdenes</h2>
            <a href="panel.php" style="color: #9b59b6; text-decoration: none; font-weight: bold;">Volver al Panel</a>
        </div>
        <hr style="border-color: #3d3d3d; margin: 20px 0;">

        <?php if(count($pedidos) > 0): ?>
            <?php foreach($pedidos as $pedido): ?>
                <div class="tarjeta-orden estado-<?php echo $pedido['estado']; ?>">
                    <div>
                        <h3 style="color: #ffffff; margin-bottom: 5px;">Orden #<?php echo $pedido['id_pedido']; ?> - Cliente: <?php echo htmlspecialchars($pedido['cliente']); ?></h3>
                        <p style="color: #a0a0a0; margin: 0;">Tipo: <strong><?php echo $pedido['tipo_servicio']; ?></strong></p>
                    </div>
                    <div style="text-align: right;">
                        <p style="margin: 0; font-size: 14px;">Estado actual:</p>
                        <h3 style="margin: 5px 0 0 0; text-transform: uppercase;"><?php echo $pedido['estado']; ?></h3>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align: center; margin-top: 50px;">
                <h3 style="color: #a0a0a0;">No hay órdenes activas.</h3>
                <p style="color: #777;">Las órdenes que tomes aparecerán aquí.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>