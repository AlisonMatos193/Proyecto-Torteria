<?php
session_start();
require 'conexion.php';

// Validamos que SOLO el Admin pueda gestionar usuarios
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Admin') {
    header("Location: panel.php");
    exit;
}

$mensaje = '';

// Lógica para registrar un nuevo empleado en el sistema
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_usuario'])) {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password']; 
    $rol = $_POST['rol'];
    
    try {
        $insertar = $conexion->prepare("INSERT INTO usuarios (nombre, correo, password, rol) VALUES (:nombre, :correo, :password, :rol)");
        $insertar->bindParam(':nombre', $nombre);
        $insertar->bindParam(':correo', $correo);
        $insertar->bindParam(':password', $password);
        $insertar->bindParam(':rol', $rol);
        
        if ($insertar->execute()) {
            $mensaje = "¡Nuevo integrante del equipo agregado con éxito!";
        }
    } catch(PDOException $e) {
        $mensaje = "Error al registrar: " . $e->getMessage();
    }
}

// Consultamos la lista de todos los usuarios registrados (ocultando la contraseña por seguridad)
$consulta = $conexion->query("SELECT id_usuario, nombre, correo, rol FROM usuarios ORDER BY rol ASC");
$lista_usuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin - Gestión de Usuarios</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .tabla-usuarios {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #1e1e1e;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
        }
        .tabla-usuarios th, .tabla-usuarios td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #3d3d3d;
        }
        .tabla-usuarios th {
            background-color: #9b59b6;
            color: white;
            text-transform: uppercase;
            font-size: 14px;
        }
        .tabla-usuarios tr:hover { background-color: #2c2c2c; }
        
        .caja-formulario {
            background-color: #2c2c2c;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 5px solid #9b59b6;
        }
        .grupo-input input, .grupo-input select {
            width: 100%;
            padding: 10px;
            background-color: #1e1e1e;
            border: 1px solid #3d3d3d;
            color: white;
            border-radius: 4px;
            margin-top: 5px;
        }
        /* Colores para identificar rápido el rol */
        .rol-Admin { color: #9b59b6; font-weight: bold; }
        .rol-Mesero { color: #3498db; font-weight: bold; }
        .rol-Cocina { color: #f39c12; font-weight: bold; }
        .rol-Repartidor { color: #2ecc71; font-weight: bold; }
    </style>
</head>
<body style="background-color: #121212; color: #e0e0e0; padding: 20px;">

    <div style="max-width: 900px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Gestión de Personal y Accesos 👥</h2>
            <a href="panel.php" style="color: #9b59b6; text-decoration: none; font-weight: bold;">Volver al Panel</a>
        </div>
        <hr style="border-color: #3d3d3d; margin: 20px 0;">

        <?php if(!empty($mensaje)): ?>
            <p style="color: #2ecc71; font-weight: bold;"><?php echo $mensaje; ?></p>
        <?php endif; ?>

        <div class="caja-formulario">
            <h3 style="margin-bottom: 15px;">Registrar Nuevo Usuario</h3>
            <form action="admin_usuarios.php" method="POST" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="grupo-input">
                    <label>Nombre Completo</label>
                    <input type="text" name="nombre" required placeholder="Ej. Carlos Pérez">
                </div>
                <div class="grupo-input">
                    <label>Correo de Acceso</label>
                    <input type="email" name="correo" required placeholder="Ej. carlos@torteria.com">
                </div>
                <div class="grupo-input">
                    <label>Contraseña Temporal</label>
                    <input type="password" name="password" required placeholder="Ingresa una clave">
                </div>
                <div class="grupo-input">
                    <label>Rol en el Sistema</label>
                    <select name="rol" required>
                        <option value="">Selecciona un puesto...</option>
                        <option value="Admin">Administrador (Acceso Total)</option>
                        <option value="Mesero">Mesero</option>
                        <option value="Cocina">Cocina / Chef</option>
                        <option value="Repartidor">Repartidor (Moto)</option>
                    </select>
                </div>
                <button type="submit" name="agregar_usuario" style="grid-column: span 2; background-color: #9b59b6; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; cursor: pointer;">Crear Cuenta de Acceso</button>
            </form>
        </div>

        <h3>Personal Registrado</h3>
        <table class="tabla-usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo Electrónico</th>
                    <th>Nivel de Acceso</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($lista_usuarios as $user): ?>
                    <tr>
                        <td style="color: #a0a0a0;">#<?php echo $user['id_usuario']; ?></td>
                        <td><?php echo htmlspecialchars($user['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($user['correo']); ?></td>
                        <td class="rol-<?php echo $user['rol']; ?>"><?php echo $user['rol']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</body>
</html>