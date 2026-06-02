<?php
session_start();
require 'conexion.php';

// Validamos acceso
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Admin') {
    header("Location: panel.php");
    exit;
}

// 1. Consultamos el historial uniendo la tabla de pedidos con los usuarios (meseros)
$sql = "SELECT p.*, u.nombre as nombre_empleado 
        FROM pedidos p 
        LEFT JOIN usuarios u ON p.id_mesero = u.id_usuario 
        ORDER BY p.fecha_hora DESC";
$consulta = $conexion->query($sql);
$pedidos = $consulta->fetchAll(PDO::FETCH_ASSOC);

// 2. Algoritmo inteligente para detectar "Clientes Frecuentes"
$nombres_clientes = array_column($pedidos, 'cliente');
$frecuencia_clientes = array_count_values($nombres_clientes);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas - Premium</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .contenedor-maestro { max-width: 1350px; margin: 40px auto; padding: 0 20px; }
        
        /* Encabezado */
        .header-historial { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-historial h1 { font-size: 26px; font-weight: 800; color: #ffffff; text-transform: uppercase; letter-spacing: 1px; }
        .btn-volver { background-color: transparent; border: 1px solid #555; color: #ccc; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: bold; transition: 0.3s; }
        .btn-volver:hover { border-color: #9b59b6; color: #fff; background-color: rgba(155, 89, 182, 0.1); }

        /* Contenedor de la Tabla */
        .caja-tabla { 
            background-color: #1e1e1e; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: 0 8px 24px rgba(0,0,0,0.6);
            border-top: 4px solid #9b59b6;
        }
        
        .tabla-premium { width: 100%; border-collapse: collapse; text-align: left; }
        
        /* Cabeceras */
        .tabla-premium th { 
            background-color: #181818; 
            color: #888; 
            font-size: 12px; 
            text-transform: uppercase; 
            letter-spacing: 1.5px; 
            padding: 20px; 
            border-bottom: 2px solid #2a2a2a; 
        }
        
        /* Celdas */
        .tabla-premium td { 
            padding: 20px; 
            border-bottom: 1px solid #2a2a2a; 
            vertical-align: top; /* Alineamos todo arriba para que se vea uniforme */
            font-size: 14px;
            color: #ccc;
        }
        .tabla-premium tr:hover { background-color: #252525; }
        .tabla-premium tr:last-child td { border-bottom: none; }

        /* Estilos de contenido interno */
        .col-folio { font-weight: 900; color: #9b59b6; font-size: 16px; }
        
        .hora-txt { font-weight: bold; color: #fff; font-size: 15px; display: block; margin-bottom: 4px; }
        .fecha-txt { font-size: 12px; color: #777; display: block; }
        
        .nombre-cliente { font-weight: bold; color: #fff; font-size: 15px; display: block; margin-bottom: 8px; }
        
        .col-producto { max-width: 280px; line-height: 1.5; color: #aaa; }
        
        .col-total { color: #f39c12; font-weight: 900; font-size: 18px; }
        .col-cajero { color: #888; text-transform: capitalize; font-weight: bold; }

        /* Etiquetas (Badges) */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 11px; font-weight: bold; display: inline-block; }
        
        /* Badges de Cliente */
        .bg-frecuente { background-color: rgba(241, 196, 15, 0.15); color: #f1c40f; border: 1px solid rgba(241,196,15,0.3); }
        .bg-nuevo { background-color: rgba(149, 165, 166, 0.15); color: #95a5a6; border: 1px solid rgba(149,165,166,0.3); }

        /* Badges de Método de Pago */
        .bg-efectivo { background-color: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46,204,113,0.3); }
        .bg-tarjeta { background-color: rgba(52, 152, 219, 0.15); color: #3498db; border: 1px solid rgba(52,152,219,0.3); }

        /* Indicador de Servicio (Puntito) */
        .tipo-servicio { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; color: #ddd; font-weight: bold; }
        .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
        .dot.comedor { background-color: #9b59b6; } /* Lila */
        .dot.domicilio { background-color: #e74c3c; } /* Rojo */
        .dot.llevar { background-color: #3498db; } /* Azul */
    </style>
</head>
<body>

<div class="contenedor-maestro">
    <div class="header-historial">
        <h1>Historial de Ventas</h1>
        <a href="panel.php" class="btn-volver">Volver al Panel</a>
    </div>

    <div class="caja-tabla">
        <table class="tabla-premium">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Fecha / Hora</th>
                    <th>Cliente</th>
                    <th>Detalle del Pedido</th>
                    <th>Servicio</th>
                    <th>Método</th>
                    <th>Total</th>
                    <th>Atendió</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($pedidos) > 0): ?>
                    <?php foreach($pedidos as $pedido): 
                        // Formatear Fecha y Hora
                        $fecha_formateada = date('d/M/Y', strtotime($pedido['fecha_hora']));
                        $hora_formateada = date('h:i A', strtotime($pedido['fecha_hora']));
                        
                        // Generar Folio
                        $folio = "V-" . str_pad($pedido['id_pedido'], 3, "0", STR_PAD_LEFT);
                        
                        // Lógica de Cliente Frecuente
                        $es_frecuente = ($frecuencia_clientes[$pedido['cliente']] > 1);
                        
                        // Cálculo estimado del total para demostración visual
                        $palabras = str_word_count($pedido['detalles_orden']);
                        $total_estimado = ($palabras > 0 ? $palabras : 1) * 45.50;

                        // Simulación de Método
                        $metodo = ($pedido['id_pedido'] % 2 == 0) ? 'Tarjeta' : 'Efectivo';
                        $clase_metodo = ($metodo == 'Efectivo') ? 'bg-efectivo' : 'bg-tarjeta';

                        // Limpiar string para la clase CSS del servicio
                        $clase_dot = strtolower(str_replace('Para ', '', $pedido['tipo_servicio']));
                        if(strpos($clase_dot, 'llevar') !== false) $clase_dot = 'llevar';
                    ?>
                        <tr>
                            <td class="col-folio"><?php echo $folio; ?></td>
                            
                            <td>
                                <div class="hora-txt"><?php echo $hora_formateada; ?></div>
                                <div class="fecha-txt"><?php echo $fecha_formateada; ?></div>
                            </td>
                            
                            <td>
                                <div class="nombre-cliente"><?php echo htmlspecialchars($pedido['cliente']); ?></div>
                                <?php if($es_frecuente): ?>
                                    <span class="badge bg-frecuente">★ Frecuente</span>
                                <?php else: ?>
                                    <span class="badge bg-nuevo">Nuevo</span>
                                <?php endif; ?>
                            </td>
                            
                            <td class="col-producto"><?php echo htmlspecialchars($pedido['detalles_orden']); ?></td>
                            
                            <td>
                                <div class="tipo-servicio">
                                    <span class="dot <?php echo $clase_dot; ?>"></span>
                                    <?php echo $pedido['tipo_servicio']; ?>
                                </div>
                            </td>
                            
                            <td><span class="badge <?php echo $clase_metodo; ?>"><?php echo $metodo; ?></span></td>
                            
                            <td class="col-total">$<?php echo number_format($total_estimado, 2); ?></td>
                            
                            <td class="col-cajero">
                                <?php echo htmlspecialchars($pedido['nombre_empleado'] ? $pedido['nombre_empleado'] : 'Admin'); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" style="text-align: center; color: #666; padding: 40px;">No hay registros de ventas en la base de datos.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>