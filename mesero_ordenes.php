<?php
// 1. INICIAR SESIÓN Y VALIDAR
session_start();
require 'conexion.php';

// Validamos que solo el Mesero (o el Admin) pueda entrar a tomar órdenes
if (!isset($_SESSION['id_usuario']) || ($_SESSION['rol'] != 'Mesero' && $_SESSION['rol'] != 'Admin')) {
    header("Location: panel.php");
    exit;
}

$mensaje_exito = '';
$mensaje_error = '';

// 2. GUARDAR LA ORDEN EN LA BASE DE DATOS
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cliente = $_POST['cliente'];
    $tipo_servicio = $_POST['tipo_servicio'];
    $detalles = $_POST['detalles'];
    $id_mesero = $_SESSION['id_usuario']; // Guardamos quién tomó la orden

    try {
        $insertar = $conexion->prepare("INSERT INTO pedidos (id_mesero, cliente, tipo_servicio, detalles_orden) VALUES (:id_mesero, :cliente, :tipo, :detalles)");
        $insertar->bindParam(':id_mesero', $id_mesero);
        $insertar->bindParam(':cliente', $cliente);
        $insertar->bindParam(':tipo', $tipo_servicio);
        $insertar->bindParam(':detalles', $detalles);
        
        if ($insertar->execute()) {
            $mensaje_exito = "¡Orden registrada con éxito! La cocina ya fue notificada.";
        }
    } catch(PDOException $e) {
        $mensaje_error = "Error al registrar la orden: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesero - Tomar Órdenes</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .caja-formulario {
            background-color: #1e1e1e;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 600px;
            border-top: 4px solid #9b59b6;
            margin: 0 auto;
        }
        .grupo-input select, .grupo-input textarea {
            width: 100%;
            padding: 12px;
            background-color: #2c2c2c;
            border: 1px solid #3d3d3d;
            border-radius: 6px;
            color: #ffffff;
            outline: none;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        .grupo-input select:focus, .grupo-input textarea:focus {
            border-color: #9b59b6;
        }
    </style>
</head>
<body style="background-color: #121212; color: #e0e0e0; padding: 20px;">

    <div style="max-width: 800px; margin: 0 auto; padding-bottom: 20px; display: flex; justify-content: space-between;">
        <h2>Panel de Meseros - Nueva Orden</h2>
        <a href="panel.php" style="color: #9b59b6; text-decoration: none; font-weight: bold;">Volver al Panel</a>
    </div>

    <div class="caja-formulario">
        <?php if(!empty($mensaje_exito)): ?>
            <p style="color: #2ecc71; font-weight: bold; margin-bottom: 15px; text-align: center;"><?php echo $mensaje_exito; ?></p>
        <?php endif; ?>
        
        <?php if(!empty($mensaje_error)): ?>
            <p style="color: #ff4d4d; font-weight: bold; margin-bottom: 15px; text-align: center;"><?php echo $mensaje_error; ?></p>
        <?php endif; ?>

        <form action="mesero_ordenes.php" method="POST">
            <div class="grupo-input">
                <label for="cliente">Nombre del Cliente o Mesa</label>
                <input type="text" id="cliente" name="cliente" placeholder="Ej. Mesa 4 o 'Para Juan'" required>
            </div>
            
            <div class="grupo-input">
                <label for="tipo_servicio">Tipo de Servicio</label>
                <select id="tipo_servicio" name="tipo_servicio" required>
                    <option value="Comedor">Para comer aquí (Comedor)</option>
                    <option value="Para Llevar">Para Llevar</option>
                    <option value="Domicilio">Para Domicilio</option>
                </select>
            </div>

            <div class="grupo-input">
                <label for="detalles">Detalles de la Orden (Cantidades, personalizaciones)</label>
                <textarea id="detalles" name="detalles" rows="4" placeholder="Ej. 2 Tortas Cubanas (sin cebolla), 1 Torta de Pastor con todo y 3 Refrescos de Cola." required></textarea>
            </div>
            
            <button type="submit" class="btn-ingresar">Enviar Orden a Cocina</button>
        </form>
    </div>

</body>
</html>