<?php
session_start();
require 'conexion.php';

// Validamos acceso
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Admin') {
    header("Location: panel.php");
    exit;
}

$mensaje = '';

// Lógica para registrar un GASTO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_gasto'])) {
    try {
        $desc = $_POST['descripcion'];
        $monto = $_POST['monto'];
        $sql_gasto = "INSERT INTO gastos (descripcion, monto) VALUES (:desc, :monto)";
        $stmt = $conexion->prepare($sql_gasto);
        $stmt->execute([':desc' => $desc, ':monto' => $monto]);
        $mensaje = "Gasto registrado correctamente.";
    } catch(PDOException $e) {
        $mensaje = "Error al registrar gasto: " . $e->getMessage();
    }
}

// 1. Consultamos los pedidos DE HOY
$sql_pedidos = "SELECT * FROM pedidos WHERE DATE(fecha_hora) = CURDATE() ORDER BY fecha_hora DESC";
$consulta_pedidos = $conexion->query($sql_pedidos);
$pedidos_hoy = $consulta_pedidos->fetchAll(PDO::FETCH_ASSOC);

// 2. Consultamos los gastos DE HOY
$sql_gastos = "SELECT * FROM gastos WHERE DATE(fecha_hora) = CURDATE() ORDER BY fecha_hora DESC";
$consulta_gastos = $conexion->query($sql_gastos);
$gastos_hoy = $consulta_gastos->fetchAll(PDO::FETCH_ASSOC);

// Variables para los cálculos
$total_ventas = 0;
$total_gastos = 0;
$total_efectivo = 0;
$total_tarjeta = 0;

// Calcular Ventas
foreach ($pedidos_hoy as $pedido) {
    // Calculamos el total simulado del pedido
    $palabras = str_word_count($pedido['detalles_orden']);
    $monto_pedido = ($palabras > 0 ? $palabras : 1) * 45.50;
    
    $total_ventas += $monto_pedido;

    // Simulamos el método de pago
    if ($pedido['id_pedido'] % 2 == 0) {
        $total_tarjeta += $monto_pedido;
    } else {
        $total_efectivo += $monto_pedido;
    }
}

// Calcular Gastos
foreach ($gastos_hoy as $gasto) {
    $total_gastos += $gasto['monto'];
}

// El dinero real que debe haber en caja (Asumiendo que los gastos salen del efectivo)
$neto_caja = $total_ventas - $total_gastos;
$efectivo_real = $total_efectivo - $total_gastos;

// Formateamos la fecha
$dias = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
$meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
$fecha_manual = $dias[date('w')] . ', ' . date('d') . ' de ' . $meses[date('n')-1] . ' de ' . date('Y');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Corte del Día Definitivo</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #0f0f0f; color: #e0e0e0; font-family: 'Segoe UI', Helvetica, sans-serif; }
        
        .contenedor-corte { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        
        .header-nav { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header-nav h1 { font-size: 24px; color: #fff; }
        .btn-volver { color: #888; text-decoration: none; font-size: 14px; font-weight: bold; transition: 0.3s; border: 1px solid #333; padding: 8px 15px; border-radius: 6px; }
        .btn-volver:hover { border-color: #f39c12; color: #f39c12; }

        /* Banners Superiores */
        .grid-banners { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        
        .banner { border-radius: 12px; padding: 25px; color: #000; box-shadow: 0 8px 20px rgba(0,0,0,0.5); }
        .banner h3 { font-size: 13px; font-weight: bold; text-transform: uppercase; margin-bottom: 10px; opacity: 0.9; }
        .banner .monto { font-size: 45px; font-weight: 900; letter-spacing: -1px; margin-bottom: 5px; }
        
        .banner-ingresos { background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%); }
        .banner-gastos { background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: #fff;}
        .banner-neto { background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%); }

        /* Grid Inferior: Pedidos vs Gastos */
        .grid-paneles { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-bottom: 30px; }

        .panel-oscuro { background-color: #1a1a1a; border: 1px solid #2a2a2a; border-radius: 12px; padding: 25px; }
        .panel-oscuro h2 { font-size: 18px; color: #fff; margin-bottom: 20px; font-weight: bold; display: flex; justify-content: space-between; align-items: center; }

        /* Tablas */
        .tabla-datos { width: 100%; border-collapse: collapse; text-align: left; }
        .tabla-datos th { color: #777; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; padding-bottom: 12px; border-bottom: 1px solid #333; }
        .tabla-datos td { padding: 15px 5px; border-bottom: 1px solid #222; color: #ccc; font-size: 14px; }
        .tabla-datos tr:last-child td { border-bottom: none; }
        
        .highlight { color: #f39c12; font-weight: bold; }
        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .bg-efectivo { background-color: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46,204,113,0.3); }
        .bg-tarjeta { background-color: rgba(52, 152, 219, 0.15); color: #3498db; border: 1px solid rgba(52,152,219,0.3); }

        /* Botones */
        .btn-accion { padding: 10px 20px; border-radius: 6px; font-weight: bold; font-size: 13px; border: none; cursor: pointer; transition: 0.3s; }
        .btn-gasto { background-color: #e74c3c; color: #fff; }
        .btn-gasto:hover { background-color: #c0392b; }
        .btn-imprimir { background-color: #f39c12; color: #000; margin-right: 10px; }
        
        /* Modal de Gastos */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center; }
        .modal-contenido { background: #1e1e1e; padding: 30px; border-radius: 12px; width: 400px; border-top: 4px solid #e74c3c; position: relative; }
        .modal-contenido input { width: 100%; padding: 12px; background: #121212; border: 1px solid #333; color: #fff; border-radius: 6px; margin-bottom: 15px; outline: none; }
        .cerrar-modal { position: absolute; top: 15px; right: 15px; color: #888; cursor: pointer; border: none; background: none; font-size: 18px; }

        @media print {
            .header-nav, .btn-gasto, .btn-imprimir { display: none !important; }
            body { background-color: #fff; color: #000; }
            .panel-oscuro { border: 1px solid #ddd; background: #fff; }
            .tabla-datos th, .tabla-datos td { color: #000; border-bottom: 1px solid #ddd; }
        }
    </style>
</head>
<body>

<div class="contenedor-corte">
    <div class="header-nav">
        <h1>Corte Operativo: <?php echo $fecha_manual; ?></h1>
        <a href="panel.php" class="btn-volver">Volver al Panel</a>
    </div>

    <?php if($mensaje): ?>
        <div style="background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #2ecc71; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold;">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <div class="grid-banners">
        <div class="banner banner-ingresos">
            <h3>📈 Total Vendido (Ingresos)</h3>
            <div class="monto">$<?php echo number_format($total_ventas, 2); ?></div>
            <p style="font-size: 13px; font-weight: bold;">(Efectivo: $<?php echo number_format($total_efectivo, 2); ?> | Tarjeta: $<?php echo number_format($total_tarjeta, 2); ?>)</p>
        </div>
        
        <div class="banner banner-gastos">
            <h3>📉 Gastos del Día (Salidas)</h3>
            <div class="monto">-$<?php echo number_format($total_gastos, 2); ?></div>
            <p style="font-size: 13px; opacity: 0.8;">Dinero retirado de caja</p>
        </div>

        <div class="banner banner-neto">
            <h3>💵 Efectivo Real en Caja</h3>
            <div class="monto">$<?php echo number_format($efectivo_real, 2); ?></div>
            <p style="font-size: 13px; opacity: 0.9;">Total Neto (Ganancia Real: $<?php echo number_format($neto_caja, 2); ?>)</p>
        </div>
    </div>

    <div class="grid-paneles">
        
        <div class="panel-oscuro">
            <h2>Detalle de Ventas de Hoy</h2>
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Hora</th>
                        <th>Cliente / Mesa</th>
                        <th>Servicio</th>
                        <th>Método</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($pedidos_hoy) > 0): ?>
                        <?php foreach($pedidos_hoy as $pedido): 
                            $hora = date('h:i A', strtotime($pedido['fecha_hora']));
                            $metodo = ($pedido['id_pedido'] % 2 == 0) ? 'Tarjeta' : 'Efectivo';
                            $clase_metodo = ($metodo == 'Efectivo') ? 'bg-efectivo' : 'bg-tarjeta';
                            
                            $palabras = str_word_count($pedido['detalles_orden']);
                            $total = ($palabras > 0 ? $palabras : 1) * 45.50;
                        ?>
                            <tr>
                                <td style="color: #999; font-size: 12px;"><?php echo $hora; ?></td>
                                <td style="font-weight: bold; color: #fff;"><?php echo htmlspecialchars($pedido['cliente']); ?></td>
                                <td><?php echo $pedido['tipo_servicio']; ?></td>
                                <td><span class="badge <?php echo $clase_metodo; ?>"><?php echo $metodo; ?></span></td>
                                <td style="text-align: right;" class="highlight">$<?php echo number_format($total, 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align: center;">No hay ventas registradas hoy.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="panel-oscuro">
            <h2>Gastos <button class="btn-accion btn-gasto" onclick="abrirModal()">+ Registrar</button></h2>
            <table class="tabla-datos">
                <thead>
                    <tr>
                        <th>Descripción</th>
                        <th style="text-align: right;">Monto</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($gastos_hoy) > 0): ?>
                        <?php foreach($gastos_hoy as $gasto): ?>
                            <tr>
                                <td>
                                    <span style="color: #fff; display: block;"><?php echo htmlspecialchars($gasto['descripcion']); ?></span>
                                    <span style="color: #666; font-size: 11px;"><?php echo date('h:i A', strtotime($gasto['fecha_hora'])); ?></span>
                                </td>
                                <td style="text-align: right; color: #e74c3c; font-weight: bold;">-$<?php echo number_format($gasto['monto'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" style="text-align: center;">No se han registrado gastos hoy.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
    
    <div style="text-align: right; margin-bottom: 40px;">
        <button class="btn-accion btn-imprimir" onclick="window.print()">🖨️ Imprimir Corte</button>
    </div>
</div>

<div id="modalGasto" class="modal">
    <div class="modal-contenido">
        <button class="cerrar-modal" onclick="cerrarModal()">✖</button>
        <h2 style="color: #fff; margin-bottom: 20px;">Registrar Salida de Efectivo</h2>
        <form method="POST">
            <input type="hidden" name="agregar_gasto" value="1">
            <label style="color: #aaa; font-size: 12px; margin-bottom: 5px; display: block;">Descripción del gasto</label>
            <input type="text" name="descripcion" required placeholder="Ej. Pago de Coca Cola, Compra de hielo...">
            
            <label style="color: #aaa; font-size: 12px; margin-bottom: 5px; display: block;">Monto retirado de caja ($)</label>
            <input type="number" step="0.01" name="monto" required placeholder="Ej. 150.50">
            
            <button type="submit" class="btn-accion btn-gasto" style="width: 100%; padding: 12px; margin-top: 10px;">Guardar Gasto</button>
        </form>
    </div>
</div>

<script>
    function abrirModal() { document.getElementById('modalGasto').style.display = 'flex'; }
    function cerrarModal() { document.getElementById('modalGasto').style.display = 'none'; }
</script>

</body>
</html>
