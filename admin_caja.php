<?php
session_start();
require 'conexion.php';

// Validamos acceso
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Admin') {
    header("Location: panel.php");
    exit;
}

$mensaje_exito = '';

// Simulamos el guardado de la venta
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cobrar'])) {
    $monto_total = $_POST['total_venta'];
    $metodo_pago = $_POST['metodo_pago'];
    $mensaje_exito = "¡Venta por $" . number_format($monto_total, 2) . " ($metodo_pago) cobrada y registrada en el ticket!";
}

// Traemos el inventario
$consulta = $conexion->query("SELECT * FROM productos ORDER BY nombre ASC");
$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Caja - Punto de Venta</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .pos-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
            margin-top: 10px;
        }
        
        /* Estilos de la sección izquierda */
        .caja-productos {
            background-color: #1e1e1e;
            padding: 20px;
            border-radius: 12px;
        }
        .grupo-input select, .grupo-input input {
            width: 100%;
            padding: 12px;
            background-color: #2c2c2c;
            border: 1px solid #3d3d3d;
            border-radius: 6px;
            color: #ffffff;
            font-size: 16px;
            margin-top: 5px;
        }

        /* Estilos del TICKET */
        .ticket-box {
            background-color: #222222;
            padding: 25px;
            border-radius: 12px;
            color: #a0a0a0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            font-family: sans-serif;
        }
        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .ticket-header h3 { color: #ffffff; margin: 0; font-size: 18px; }
        .btn-limpiar {
            background-color: transparent;
            border: 1px solid #555;
            color: #ccc;
            padding: 5px 15px;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-limpiar:hover { background-color: #333; }
        
        .ticket-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; }
        .ticket-row.total {
            border-top: 1px dashed #555;
            border-bottom: 1px dashed #555;
            padding: 15px 0;
            margin: 20px 0;
            align-items: center;
        }
        .ticket-row.total span { color: #f39c12; font-size: 24px; font-weight: 900; letter-spacing: 1px; }
        
        /* Grid para Pago y Cambio */
        .pago-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px; }
        .pago-grid label { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #888; margin-bottom: 5px; display: block; }
        .pago-grid input {
            background-color: #1a1a1a;
            border: 1px solid #333;
            padding: 12px;
            border-radius: 6px;
            color: white;
            width: 100%;
            font-size: 16px;
            outline: none;
        }
        .pago-grid input:focus { border-color: #f39c12; }
        /* Efecto visual cuando se bloquea el campo de pago */
        .pago-grid input:read-only { background-color: #2c2c2c; color: #777; cursor: not-allowed; }
        
        .metodo-pago select {
            background-color: #1a1a1a;
            border: 1px solid #333;
            padding: 12px;
            border-radius: 6px;
            color: white;
            width: 100%;
            font-size: 16px;
            margin-bottom: 20px;
            outline: none;
        }

        .btn-cobrar {
            background-color: #f39c12;
            color: #000000;
            border: none;
            padding: 15px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-cobrar:hover { background-color: #e67e22; }
    </style>
</head>
<body style="background-color: #121212; color: #e0e0e0; padding: 20px;">

    <div style="max-width: 1100px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Punto de Venta Rápido</h2>
            <a href="panel.php" style="color: #9b59b6; text-decoration: none; font-weight: bold;">Volver al Panel</a>
        </div>
        <hr style="border-color: #3d3d3d; margin: 20px 0;">

        <?php if(!empty($mensaje_exito)): ?>
            <div style="background-color: #2ecc71; color: #000; padding: 15px; border-radius: 6px; font-weight: bold; text-align: center; margin-bottom: 20px;">
                <?php echo $mensaje_exito; ?>
            </div>
        <?php endif; ?>

        <form action="admin_caja.php" method="POST" class="pos-container">
            
            <div class="caja-productos">
                <h3 style="color: #fff; margin-bottom: 20px;">Ingresar Cobro</h3>
                <div class="grupo-input">
                    <label>Seleccionar del Inventario</label>
                    <select id="producto_select" onchange="agregarAlTicket()">
                        <option value="0">Cobro libre (Ingresar total manual abajo)</option>
                        <?php foreach($productos as $prod): ?>
                            <option value="<?php echo $prod['precio']; ?>"><?php echo htmlspecialchars($prod['nombre']); ?> - $<?php echo number_format($prod['precio'], 2); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grupo-input" style="margin-top: 20px;">
                    <label>Monto Libre a Cobrar ($)</label>
                    <input type="number" step="0.01" id="monto_libre" placeholder="0.00" oninput="calcularTicketManual()">
                </div>
                
                <div style="text-align: center; margin-top: 50px; opacity: 0.3;">
                    <span style="font-size: 80px;">🛒</span>
                    <p>Módulo de cobro directo a caja</p>
                </div>
            </div>

            <div class="ticket-box">
                <div class="ticket-header">
                    <h3>🧾 Ticket</h3>
                    <button type="button" class="btn-limpiar" onclick="limpiarTicket()">Limpiar</button>
                </div>

                <div class="ticket-row">
                    <span>Subtotal</span>
                    <span id="ui_subtotal">$0.00</span>
                </div>
                <div class="ticket-row">
                    <span>IVA (16%)</span>
                    <span id="ui_iva">$0.00</span>
                </div>

                <div class="ticket-row total">
                    <span>TOTAL</span>
                    <span id="ui_total">$0.00</span>
                </div>

                <input type="hidden" id="total_venta" name="total_venta" value="0">

                <div class="metodo-pago">
                    <label style="font-size: 12px; color: #888; text-transform: uppercase; letter-spacing: 1px; display: block; margin-bottom: 5px;">Método de Pago</label>
                    <select name="metodo_pago" id="metodo_pago" onchange="verificarMetodoPago()">
                        <option value="Efectivo">Efectivo</option>
                        <option value="Tarjeta">Tarjeta de Crédito / Débito</option>
                        <option value="Transferencia">Transferencia</option>
                    </select>
                </div>

                <div class="pago-grid">
                    <div>
                        <label>Pago Recibido</label>
                        <input type="number" step="0.01" id="pago_recibido" placeholder="$0" oninput="calcularCambio()">
                    </div>
                    <div>
                        <label>Cambio</label>
                        <input type="text" id="cambio_devolver" placeholder="$0.00" readonly>
                    </div>
                </div>

                <button type="submit" name="cobrar" class="btn-cobrar">✓ Cobrar Venta</button>
            </div>
        </form>
    </div>

    <script>
        let totalActual = 0;

        function actualizarUI() {
            let subtotal = totalActual / 1.16;
            let iva = totalActual - subtotal;

            document.getElementById('ui_subtotal').innerText = "$" + subtotal.toFixed(2);
            document.getElementById('ui_iva').innerText = "$" + iva.toFixed(2);
            document.getElementById('ui_total').innerText = "$" + totalActual.toFixed(2);
            document.getElementById('total_venta').value = totalActual.toFixed(2);
            
            verificarMetodoPago(); // Re-verifica el pago por si cambió el total mientras estaba en Tarjeta
        }

        function agregarAlTicket() {
            let select = document.getElementById('producto_select');
            let precio = parseFloat(select.value) || 0;
            totalActual = precio;
            document.getElementById('monto_libre').value = ''; 
            actualizarUI();
        }

        function calcularTicketManual() {
            let manual = parseFloat(document.getElementById('monto_libre').value) || 0;
            totalActual = manual;
            document.getElementById('producto_select').value = "0"; 
            actualizarUI();
        }

        // NUEVA FUNCIÓN: Verifica si es tarjeta o efectivo para bloquear el cambio
        function verificarMetodoPago() {
            let metodo = document.getElementById('metodo_pago').value;
            let inputPago = document.getElementById('pago_recibido');
            let inputCambio = document.getElementById('cambio_devolver');

            if (metodo === 'Tarjeta' || metodo === 'Transferencia') {
                // Bloquear y auto-completar
                inputPago.value = totalActual > 0 ? totalActual.toFixed(2) : '';
                inputPago.readOnly = true;
                inputCambio.value = "$0.00";
                inputCambio.style.color = "#777";
            } else {
                // Desbloquear para Efectivo
                if(inputPago.readOnly) {
                    inputPago.value = ''; // Limpiar si venía de tarjeta
                }
                inputPago.readOnly = false;
                calcularCambio();
            }
        }

        function calcularCambio() {
            // Si está en tarjeta, no calcular cambio
            if(document.getElementById('metodo_pago').value !== 'Efectivo') return;

            let pago = parseFloat(document.getElementById('pago_recibido').value) || 0;
            let inputCambio = document.getElementById('cambio_devolver');

            if (pago > 0 && pago >= totalActual) {
                let cambio = pago - totalActual;
                inputCambio.value = "$" + cambio.toFixed(2);
                inputCambio.style.color = "#f39c12";
            } else {
                inputCambio.value = "";
            }
        }

        function limpiarTicket() {
            totalActual = 0;
            document.getElementById('monto_libre').value = '';
            document.getElementById('producto_select').value = '0';
            document.getElementById('pago_recibido').value = '';
            document.getElementById('metodo_pago').value = 'Efectivo'; // Regresar a efectivo por defecto
            actualizarUI();
        }
    </script>
</body>
</html>