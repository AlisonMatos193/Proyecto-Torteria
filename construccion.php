<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Módulo en Desarrollo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #121212; color: #e0e0e0; padding: 50px; text-align: center; font-family: sans-serif;">

    <div style="background-color: #1e1e1e; max-width: 600px; margin: 0 auto; padding: 40px; border-radius: 12px; border-top: 4px solid #f39c12; box-shadow: 0 8px 24px rgba(0,0,0,0.5);">
        <h1 style="color: #f39c12; font-size: 48px; margin-bottom: 10px;">🚧</h1>
        <h2 style="color: #ffffff;">Módulo en Fase de Desarrollo</h2>
        <p style="color: #a0a0a0; margin: 20px 0; line-height: 1.6;">
            Esta función forma parte de la Etapa 2 de despliegue del sistema. La arquitectura base ya está preparada para su futura implementación.
        </p>
        <a href="panel.php" style="display: inline-block; background-color: #9b59b6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">Regresar al Panel Principal</a>
    </div>

</body>
</html>