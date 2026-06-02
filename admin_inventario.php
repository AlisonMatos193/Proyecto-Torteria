<?php
session_start();
require 'conexion.php';

// Validamos acceso
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Admin') {
    header("Location: panel.php");
    exit;
}

$mensaje = '';

// LÓGICA DE LOS BOTONES (Agregar, Surtir, Editar)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    try {
        if ($_POST['accion'] == 'agregar') {
            $sql = "INSERT INTO insumos (nombre, categoria, stock_actual, stock_minimo, unidad) VALUES (:nom, :cat, :act, :min, :uni)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':nom'=>$_POST['nombre'], ':cat'=>$_POST['categoria'], ':act'=>$_POST['stock'], ':min'=>$_POST['minimo'], ':uni'=>$_POST['unidad']]);
            $mensaje = "Insumo agregado correctamente.";
            
        } elseif ($_POST['accion'] == 'surtir') {
            // Sumamos la cantidad nueva al stock actual
            $sql = "UPDATE insumos SET stock_actual = stock_actual + :cant WHERE id_insumo = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':cant'=>$_POST['cantidad_surtir'], ':id'=>$_POST['id_insumo']]);
            $mensaje = "Stock surtido con éxito.";
            
        } elseif ($_POST['accion'] == 'editar') {
            $sql = "UPDATE insumos SET nombre = :nom, categoria = :cat, stock_minimo = :min, unidad = :uni WHERE id_insumo = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':nom'=>$_POST['nombre'], ':cat'=>$_POST['categoria'], ':min'=>$_POST['minimo'], ':uni'=>$_POST['unidad'], ':id'=>$_POST['id_insumo']]);
            $mensaje = "Insumo actualizado correctamente.";
        }
    } catch(PDOException $e) {
        $mensaje = "Error: " . $e->getMessage();
    }
}

// Consultamos los insumos
$consulta = $conexion->query("SELECT * FROM insumos ORDER BY categoria ASC, nombre ASC");
$insumos = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Cálculo de Alertas
$alertas = 0;
foreach($insumos as &$insumo) {
    if ($insumo['stock_actual'] <= ($insumo['stock_minimo'] * 0.5)) {
        $insumo['estado'] = 'Crítico';
        $insumo['color'] = '#e74c3c';
        $alertas++;
    } elseif ($insumo['stock_actual'] < $insumo['stock_minimo']) {
        $insumo['estado'] = 'Bajo';
        $insumo['color'] = '#f39c12';
        $alertas++;
    } else {
        $insumo['estado'] = 'OK';
        $insumo['color'] = '#2ecc71';
    }
    
    $porcentaje = ($insumo['stock_actual'] / ($insumo['stock_minimo'] * 2)) * 100;
    if($porcentaje > 100) $porcentaje = 100;
    $insumo['barra'] = $porcentaje;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Insumos</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; display: block !important; }
        
        .contenedor-maestro { max-width: 1200px; margin: 0 auto; padding: 20px; display: block; }
        
        /* Encabezado */
        .encabezado { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; padding-bottom: 20px; margin-bottom: 20px; }
        .encabezado h1 { font-size: 32px; font-weight: 900; letter-spacing: -1px; color: #fff; text-transform: uppercase; }
        .reloj { color: #888; font-size: 16px; }

        /* Toolbar */
        .toolbar { display: flex; gap: 15px; align-items: center; margin-bottom: 30px; }
        .btn-agregar { background-color: #f39c12; color: #000; border: none; padding: 12px 24px; font-weight: bold; border-radius: 8px; cursor: pointer; font-size: 14px; transition: 0.3s; }
        .btn-agregar:hover { background-color: #e67e22; }
        .alerta-stock { background-color: rgba(231, 76, 60, 0.15); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.3); padding: 10px 20px; border-radius: 20px; font-weight: bold; font-size: 14px; }
        .link-panel { margin-left: auto; color: #9b59b6; text-decoration: none; font-weight: bold; transition: 0.3s; }
        .link-panel:hover { color: #8e44ad; }

        /* Tabla */
        .caja-tabla { background-color: #1e1e1e; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        .tabla-insumos { width: 100%; border-collapse: collapse; }
        .tabla-insumos th { text-align: left; padding: 18px 20px; color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #333; }
        .tabla-insumos td { padding: 18px 20px; border-bottom: 1px solid #2a2a2a; vertical-align: middle; }
        .tabla-insumos tr:last-child td { border-bottom: none; }
        .tabla-insumos tr:hover { background-color: #252525; }
        
        .nombre { font-weight: bold; color: #fff; font-size: 15px; }
        .cat { color: #aaa; font-size: 14px; }
        
        /* Barras de Stock */
        .stock-txt { font-weight: bold; margin-bottom: 8px; display: block; font-size: 14px; }
        .barra-fondo { width: 120px; background-color: #333; height: 6px; border-radius: 3px; overflow: hidden; }
        .barra-progreso { height: 100%; border-radius: 3px; }
        
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; border: 1px solid transparent; }
        .b-ok { color: #2ecc71; border-color: #2ecc71; background-color: rgba(46, 204, 113, 0.1); }
        .b-bajo { color: #f39c12; border-color: #f39c12; background-color: rgba(243, 156, 18, 0.1); }
        .b-critico { color: #e74c3c; border-color: #e74c3c; background-color: rgba(231, 76, 60, 0.1); }

        /* Botones de acción */
        .acciones { display: flex; gap: 8px; }
        .btn-accion { background: transparent; border: 1px solid #555; padding: 6px 12px; border-radius: 6px; color: #ccc; cursor: pointer; font-weight: bold; font-size: 13px; transition: 0.2s; }
        .btn-accion.surtir { color: #2ecc71; border-color: #2ecc71; }
        .btn-accion.surtir:hover { background: rgba(46, 204, 113, 0.1); }
        .btn-accion:hover { background: #333; }

        /* MODALES (Ventanas Emergentes) */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center; }
        .modal-contenido { background: #1e1e1e; padding: 30px; border-radius: 12px; width: 400px; border-top: 4px solid #9b59b6; position: relative; }
        .cerrar-modal { position: absolute; top: 15px; right: 15px; color: #888; cursor: pointer; font-size: 20px; border: none; background: none; }
        .modal h2 { margin-bottom: 20px; font-size: 20px; color: #fff; }
        .grupo { margin-bottom: 15px; }
        .grupo label { display: block; margin-bottom: 5px; color: #aaa; font-size: 13px; text-transform: uppercase; }
        .grupo input, .grupo select { width: 100%; padding: 10px; background: #121212; border: 1px solid #333; color: #fff; border-radius: 6px; outline: none; }
        .grupo input:focus, .grupo select:focus { border-color: #9b59b6; }
        .btn-guardar { background: #9b59b6; color: #fff; border: none; width: 100%; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-guardar:hover { background: #8e44ad; }
    </style>
</head>
<body>

<div class="contenedor-maestro">
    
    <div class="encabezado">
        <h1>Inventario de Insumos</h1>
        <div class="reloj" id="reloj">Cargando hora...</div>
    </div>

    <?php if($mensaje): ?>
        <div style="background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #2ecc71; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; text-align: center;">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <div class="toolbar">
        <button class="btn-agregar" onclick="abrirModal('modalAgregar')">+ Agregar Insumo</button>
        <?php if($alertas > 0): ?>
            <div class="alerta-stock">⚠️ <?php echo $alertas; ?> insumo(s) con stock bajo</div>
        <?php endif; ?>
        <a href="panel.php" class="link-panel">Volver al Panel Principal</a>
    </div>

    <div class="caja-tabla">
        <table class="tabla-insumos">
            <thead>
                <tr>
                    <th>Insumo</th>
                    <th>Categoría</th>
                    <th>Stock Actual</th>
                    <th>Mínimo Permitido</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($insumos as $ins): ?>
                    <tr>
                        <td class="nombre"><?php echo htmlspecialchars($ins['nombre']); ?></td>
                        <td class="cat"><?php echo htmlspecialchars($ins['categoria']); ?></td>
                        <td>
                            <span class="stock-txt" style="color: <?php echo $ins['color']; ?>;">
                                <?php echo $ins['stock_actual']; ?> <?php echo $ins['unidad']; ?>
                            </span>
                            <div class="barra-fondo">
                                <div class="barra-progreso" style="width: <?php echo $ins['barra']; ?>%; background-color: <?php echo $ins['color']; ?>;"></div>
                            </div>
                        </td>
                        <td style="color: #888; font-size: 14px;"><?php echo $ins['stock_minimo']; ?> <?php echo $ins['unidad']; ?></td>
                        <td>
                            <span class="badge b-<?php echo strtolower($ins['estado'] == 'Crítico' ? 'critico' : $ins['estado']); ?>">
                                <?php echo $ins['estado']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="acciones">
                                <button class="btn-accion surtir" onclick="abrirSurtir(<?php echo $ins['id_insumo']; ?>, '<?php echo htmlspecialchars($ins['nombre']); ?>', '<?php echo $ins['unidad']; ?>')">+ Surtir</button>
                                <button class="btn-accion" onclick="abrirEditar(<?php echo $ins['id_insumo']; ?>, '<?php echo htmlspecialchars($ins['nombre']); ?>', '<?php echo htmlspecialchars($ins['categoria']); ?>', <?php echo $ins['stock_minimo']; ?>, '<?php echo $ins['unidad']; ?>')">✏️ Editar</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<div id="modalAgregar" class="modal">
    <div class="modal-contenido">
        <button class="cerrar-modal" onclick="cerrarModal('modalAgregar')">✖</button>
        <h2>Nuevo Insumo</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="agregar">
            <div class="grupo"><label>Nombre del Insumo</label><input type="text" name="nombre" required></div>
            <div class="grupo"><label>Categoría</label>
                <select name="categoria" required>
                    <option value="Carnes">Carnes</option>
                    <option value="Panes">Panes</option>
                    <option value="Verduras">Verduras</option>
                    <option value="Salsas">Salsas</option>
                    <option value="Bebidas">Bebidas</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>
            <div class="grupo" style="display:flex; gap:10px;">
                <div style="flex:1;"><label>Stock Inicial</label><input type="number" step="0.01" name="stock" required></div>
                <div style="flex:1;"><label>Medida</label>
                    <select name="unidad"><option value="kg">Kilos (kg)</option><option value="pz">Piezas (pz)</option><option value="lt">Litros (lt)</option></select>
                </div>
            </div>
            <div class="grupo"><label>Alerta de Stock Mínimo</label><input type="number" step="0.01" name="minimo" required></div>
            <button type="submit" class="btn-guardar">Guardar Insumo</button>
        </form>
    </div>
</div>

<div id="modalSurtir" class="modal">
    <div class="modal-contenido" style="border-top-color: #2ecc71;">
        <button class="cerrar-modal" onclick="cerrarModal('modalSurtir')">✖</button>
        <h2>Surtir Insumo</h2>
        <p id="surtir_nombre" style="color: #aaa; margin-bottom: 15px; font-size: 14px;"></p>
        <form method="POST">
            <input type="hidden" name="accion" value="surtir">
            <input type="hidden" name="id_insumo" id="surtir_id">
            <div class="grupo"><label>Cantidad a agregar (<span id="surtir_unidad"></span>)</label><input type="number" step="0.01" name="cantidad_surtir" required placeholder="Ej. 5"></div>
            <button type="submit" class="btn-guardar" style="background: #2ecc71;">Registrar Entrada</button>
        </form>
    </div>
</div>

<div id="modalEditar" class="modal">
    <div class="modal-contenido" style="border-top-color: #f39c12;">
        <button class="cerrar-modal" onclick="cerrarModal('modalEditar')">✖</button>
        <h2>Editar Insumo</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="id_insumo" id="editar_id">
            <div class="grupo"><label>Nombre del Insumo</label><input type="text" name="nombre" id="editar_nombre" required></div>
            <div class="grupo"><label>Categoría</label>
                <select name="categoria" id="editar_categoria" required>
                    <option value="Carnes">Carnes</option>
                    <option value="Panes">Panes</option>
                    <option value="Verduras">Verduras</option>
                    <option value="Salsas">Salsas</option>
                    <option value="Bebidas">Bebidas</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>
            <div class="grupo" style="display:flex; gap:10px;">
                <div style="flex:1;"><label>Mínimo Permitido</label><input type="number" step="0.01" name="minimo" id="editar_minimo" required></div>
                <div style="flex:1;"><label>Medida</label>
                    <select name="unidad" id="editar_unidad"><option value="kg">Kilos (kg)</option><option value="pz">Piezas (pz)</option><option value="lt">Litros (lt)</option></select>
                </div>
            </div>
            <button type="submit" class="btn-guardar" style="background: #f39c12;">Actualizar Insumo</button>
        </form>
    </div>
</div>

<script>
    // Reloj
    function actualizarReloj() {
        let d = new Date(); let h = d.getHours(); let m = d.getMinutes().toString().padStart(2, '0'); let s = d.getSeconds().toString().padStart(2, '0');
        let ampm = h >= 12 ? 'p.m.' : 'a.m.'; h = h % 12; h = h ? h : 12; 
        document.getElementById('reloj').innerText = h + ':' + m + ':' + s + ' ' + ampm;
    }
    setInterval(actualizarReloj, 1000); actualizarReloj();

    // Control de Modales
    function abrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function cerrarModal(id) { document.getElementById(id).style.display = 'none'; }
    
    // Pasar datos al modal de Surtir
    function abrirSurtir(id, nombre, unidad) {
        document.getElementById('surtir_id').value = id;
        document.getElementById('surtir_nombre').innerText = "Abasteciendo: " + nombre;
        document.getElementById('surtir_unidad').innerText = unidad;
        abrirModal('modalSurtir');
    }

    // Pasar datos al modal de Editar
    function abrirEditar(id, nombre, categoria, minimo, unidad) {
        document.getElementById('editar_id').value = id;
        document.getElementById('editar_nombre').value = nombre;
        document.getElementById('editar_categoria').value = categoria;
        document.getElementById('editar_minimo').value = minimo;
        document.getElementById('editar_unidad').value = unidad;
        abrirModal('modalEditar');
    }
</script>
</body>
</html>