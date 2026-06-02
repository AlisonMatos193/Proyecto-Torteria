<?php
session_start();

// Validamos que solo la Cocina pueda entrar
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Cocina') {
    header("Location: panel.php");
    exit;
}

$mensaje_exito = '';

// Simulamos el envío de la alerta para la demostración
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $mensaje_exito = "¡Alerta enviada! El administrador ha sido notificado para reabastecer el inventario.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cocina - Reportar Insumos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .caja-formulario {
            background-color: #1e1e1e;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.5);
            width: 100%;
            max-width: 500px;
            border-top: 4px solid #ff4d4d; /* Borde rojo para alertas */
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
            font-family: inherit;
        }
    </style>
</head>
<body style="background-color: #121212; color: #e0e0e0; padding: 20px;">

    <div style="max-width: 800px; margin: 0 auto; padding-bottom: 20px; display: flex; justify-content: space-between;">
        <h2>Panel de Cocina - Alertas de Insumos</h2>
        <a href="panel.php" style="color: #9b59b6; text-decoration: none; font-weight: bold;">Volver al Panel</a>
    </div>

    <div class="caja-formulario">
        <?php if(!empty($mensaje_exito)): ?>
            <p style="color: #2ecc71; font-weight: bold; margin-bottom: 15px; text-align: center;"><?php echo $mensaje_exito; ?></p>
        <?php endif; ?>

        <p style="margin-bottom: 20px; color: #a0a0a0; text-align: center;">Usa este formulario para notificar urgencias de inventario.</p>

        <form action="cocina_insumos.php" method="POST">
            <div class="grupo-input">
                <label for="insumo">¿Qué insumo se está agotando?</label>
                <select id="insumo" name="insumo" required>
                    <option value="">Selecciona un ingrediente...</option>
                    <option value="Pan Francés">Pan Francés / Telera</option>
                    <option value="Carne al Pastor">Carne al Pastor</option>
                    <option value="Queso Oaxaca">Queso Oaxaca</option>
                    <option value="Verduras">Verduras (Tomate, Cebolla, Aguacate)</option>
                    <option value="Refrescos">Refrescos embotellados</option>
                </select>
            </div>

            <div class="grupo-input">
                <label for="nivel_urgencia">Nivel de Urgencia</label>
                <select id="nivel_urgencia" name="nivel_urgencia" required>
                    <option value="Medio">Medio (Queda poco, reabastecer hoy)</option>
                    <option value="Alto">Alto (Agotado, detener ventas temporalmente)</option>
                </select>
            </div>
            
            <button type="submit" class="btn-ingresar" style="background-color: #ff4d4d;">Enviar Alerta Urgente</button>
        </form>
    </div>

</body>
</html>