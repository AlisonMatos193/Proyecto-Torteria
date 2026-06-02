<?php
// Configuración de la base de datos
$host = 'localhost';
$dbname = 'torteria_4_fantasticos';
$usuario = 'root'; // Usuario por defecto de XAMPP
$contrasena = '28Ru09Bi04@';  // Contraseña por defecto de XAMPP (suele estar vacía)

try {
    // Intentamos conectar a la base de datos usando PDO
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $usuario, $contrasena);
    
    // Configuramos el sistema para que nos avise si hay errores (cumple con la rúbrica)
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Si quieres probar que funciona, puedes descomentar la siguiente línea quitando las dos barras:
    // echo "¡Conexión exitosa a la Tortería!";

} catch(PDOException $e) {
    // Si algo falla (ej. base de datos apagada), el sistema se detiene y avisa, evitando que colapse la página
    die("Error crítico de conexión: " . $e->getMessage());
}
?>