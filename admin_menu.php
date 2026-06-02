<?php
session_start();
require 'conexion.php';

// Validamos acceso
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Admin') {
    header("Location: panel.php");
    exit;
}

$mensaje = '';

// LÓGICA DE ACCIONES
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['accion'])) {
    try {
        if ($_POST['accion'] == 'agregar') {
            $sql = "INSERT INTO productos (nombre, descripcion, precio, categoria, estado, icono) VALUES (:nom, :desc, :pre, :cat, 'Disponible', :ico)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':nom' => $_POST['nombre'], 
                ':desc' => $_POST['descripcion'], 
                ':pre' => $_POST['precio'], 
                ':cat' => $_POST['categoria'],
                ':ico' => $_POST['icono']
            ]);
            $mensaje = "Producto agregado exitosamente al menú.";
            
        } elseif ($_POST['accion'] == 'toggle_estado') {
            $nuevo_estado = ($_POST['estado_actual'] == 'Disponible') ? 'Oculto' : 'Disponible';
            $sql = "UPDATE productos SET estado = :est WHERE id_producto = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':est' => $nuevo_estado, ':id' => $_POST['id_producto']]);
            
        } elseif ($_POST['accion'] == 'eliminar') {
            $sql = "DELETE FROM productos WHERE id_producto = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([':id' => $_POST['id_producto']]);
            $mensaje = "Producto eliminado del sistema.";
        }
    } catch(PDOException $e) {
        $mensaje = "Error: " . $e->getMessage();
    }
}

// Consultamos el menú
$consulta = $conexion->query("SELECT * FROM productos ORDER BY categoria ASC, nombre ASC");
$menu = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú y Precios</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background-color: #121212; color: #e0e0e0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .contenedor-maestro { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        /* Encabezado */
        .encabezado { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #333; padding-bottom: 20px; margin-bottom: 20px; }
        .encabezado h1 { font-size: 32px; font-weight: 900; letter-spacing: -1px; color: #fff; text-transform: uppercase; }
        .reloj { color: #888; font-size: 16px; display: flex; gap: 15px; align-items: center; }
        .btn-volver { color: #9b59b6; text-decoration: none; font-weight: bold; font-size: 14px; transition: 0.3s; }
        .btn-volver:hover { color: #8e44ad; }

        /* Toolbar */
        .toolbar { display: flex; justify-content: flex-end; margin-bottom: 30px; }
        .btn-agregar { background-color: #f39c12; color: #000; border: none; padding: 12px 24px; font-weight: bold; border-radius: 8px; cursor: pointer; font-size: 14px; transition: 0.3s; }
        .btn-agregar:hover { background-color: #e67e22; }

        /* Tabla Menú */
        .caja-tabla { background-color: #1a1a1a; border-radius: 12px; overflow: hidden; border: 1px solid #2a2a2a; }
        .tabla-menu { width: 100%; border-collapse: collapse; }
        .tabla-menu th { text-align: left; padding: 18px 20px; color: #777; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; border-bottom: 1px solid #333; }
        .tabla-menu td { padding: 18px 20px; border-bottom: 1px solid #222; vertical-align: middle; }
        .tabla-menu tr:hover { background-color: #222; }
        
        .col-producto { font-weight: bold; color: #fff; font-size: 15px; display: flex; align-items: center; gap: 10px; }
        .col-cat { color: #aaa; font-size: 14px; }
        .col-precio { color: #f39c12; font-weight: 900; font-size: 16px; }
        
        /* Badges de Estado */
        .badge { padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: bold; display: inline-block; }
        .b-disponible { background-color: rgba(46, 204, 113, 0.1); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3); }
        .b-oculto { background-color: rgba(149, 165, 166, 0.1); color: #95a5a6; border: 1px solid rgba(149, 165, 166, 0.3); }

        /* Botones de Acción de Tabla */
        .acciones-form { display: flex; gap: 10px; align-items: center; }
        .btn-ocultar { background: transparent; border: 1px solid #555; padding: 6px 15px; border-radius: 20px; color: #ccc; cursor: pointer; font-size: 12px; transition: 0.2s; }
        .btn-ocultar:hover { background: #333; color: #fff; }
        .btn-eliminar { background: #e74c3c; border: none; padding: 6px 10px; border-radius: 6px; color: #fff; cursor: pointer; font-weight: bold; font-size: 12px; transition: 0.2s; }
        .btn-eliminar:hover { background: #c0392b; }

        /* Modal */
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 1000; justify-content: center; align-items: center; }
        .modal-contenido { background: #1e1e1e; padding: 30px; border-radius: 12px; width: 450px; border-top: 4px solid #f39c12; position: relative; }
        .cerrar-modal { position: absolute; top: 15px; right: 15px; color: #888; cursor: pointer; border: none; background: none; font-size: 20px; }
        .grupo { margin-bottom: 15px; }
        .grupo label { display: block; margin-bottom: 5px; color: #aaa; font-size: 12px; text-transform: uppercase; }
        .grupo input, .grupo select, .grupo textarea { width: 100%; padding: 12px; background: #121212; border: 1px solid #333; color: #fff; border-radius: 6px; outline: none; }
        .grupo input:focus, .grupo select:focus, .grupo textarea:focus { border-color: #f39c12; }
        .btn-guardar { background: #f39c12; color: #000; border: none; width: 100%; padding: 14px; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

<div class="contenedor-maestro">
    
    <div class="encabezado">
        <h1>Menú y Precios</h1>
        <div class="reloj">
            <span id="reloj"></span>
            <a href="panel.php" class="btn-volver">Volver al Panel</a>
        </div>
    </div>

    <?php if($mensaje): ?>
        <div style="background: rgba(46, 204, 113, 0.2); border: 1px solid #2ecc71; color: #2ecc71; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: bold; text-align: center;">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <div class="toolbar">
        <button class="btn-agregar" onclick="abrirModal()">+ Agregar Producto</button>
    </div>

    <div class="caja-tabla">
        <table class="tabla-menu">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($menu) > 0): ?>
                    <?php foreach($menu as $item): ?>
                        <tr>
                            <td class="col-producto">
                                <span><?php echo $item['icono']; ?></span> 
                                <?php echo htmlspecialchars($item['nombre']); ?>
                            </td>
                            <td class="col-cat"><?php echo htmlspecialchars($item['categoria']); ?></td>
                            <td class="col-precio">$<?php echo number_format($item['precio'], 2); ?></td>
                            <td>
                                <span class="badge <?php echo ($item['estado'] == 'Disponible') ? 'b-disponible' : 'b-oculto'; ?>">
                                    <?php echo $item['estado']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="acciones-form">
                                    <form method="POST" style="margin:0;">
                                        <input type="hidden" name="accion" value="toggle_estado">
                                        <input type="hidden" name="id_producto" value="<?php echo $item['id_producto']; ?>">
                                        <input type="hidden" name="estado_actual" value="<?php echo $item['estado']; ?>">
                                        <button type="submit" class="btn-ocultar">
                                            <?php echo ($item['estado'] == 'Disponible') ? 'Ocultar' : 'Mostrar'; ?>
                                        </button>
                                    </form>
                                    
                                    <form method="POST" style="margin:0;" onsubmit="return confirm('¿Estás seguro de eliminar este producto para siempre?');">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id_producto" value="<?php echo $item['id_producto']; ?>">
                                        <button type="submit" class="btn-eliminar">✖</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align: center; padding: 30px; color: #777;">El menú está vacío.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<div id="modalProducto" class="modal">
    <div class="modal-contenido">
        <button class="cerrar-modal" onclick="cerrarModal()">✖</button>
        <h2 style="color: #fff; margin-bottom: 20px;">Nuevo Producto</h2>
        <form method="POST">
            <input type="hidden" name="accion" value="agregar">
            
            <div style="display: flex; gap: 10px;">
                <div class="grupo" style="width: 80px;">
                    <label>Icono</label>
                    <input type="text" name="icono" value="🥪" required>
                </div>
                <div class="grupo" style="flex: 1;">
                    <label>Nombre del Producto</label>
                    <input type="text" name="nombre" required placeholder="Ej. Torta Hawaiana">
                </div>
            </div>

            <div style="display: flex; gap: 10px;">
                <div class="grupo" style="flex: 1;">
                    <label>Categoría</label>
                    <select name="categoria" required>
                        <option value="Tortas">Tortas</option>
                        <option value="Bebidas">Bebidas</option>
                        <option value="Extras">Extras</option>
                        <option value="Postres">Postres</option>
                    </select>
                </div>
                <div class="grupo" style="flex: 1;">
                    <label>Precio ($)</label>
                    <input type="number" step="0.01" name="precio" required placeholder="Ej. 75.00">
                </div>
            </div>

            <div class="grupo">
                <label>Descripción / Ingredientes (Opcional)</label>
                <textarea name="descripcion" rows="2" placeholder="Jamón, piña, quesillo..."></textarea>
            </div>

            <button type="submit" class="btn-guardar">Guardar en Menú</button>
        </form>
    </div>
</div>

<script>
    // Reloj
    function actualizarReloj() {
        let d = new Date(); let h = d.getHours(); let m = d.getMinutes().toString().padStart(2, '0');
        let ampm = h >= 12 ? 'p.m.' : 'a.m.'; h = h % 12; h = h ? h : 12; 
        document.getElementById('reloj').innerText = h + ':' + m + ' ' + ampm;
    }
    setInterval(actualizarReloj, 1000); actualizarReloj();

    // Modales
    function abrirModal() { document.getElementById('modalProducto').style.display = 'flex'; }
    function cerrarModal() { document.getElementById('modalProducto').style.display = 'none'; }
</script>
</body>
</html>