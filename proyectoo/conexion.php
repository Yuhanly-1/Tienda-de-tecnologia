<?php
// conexion.php - Versión con manejo de errores

// Definir constantes (más seguro que variables)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '1234');
define('DB_NAME', 'LOGIN_Y_REGISTRO');  // ← Cambia por tu base de datos

// Verificar que las constantes estén definidas
if (!defined('DB_HOST') || !defined('DB_NAME')) {
    die("Error: Configuración de base de datos incompleta");
}

// Crear conexión
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar errores
if ($conn->connect_error) {
    die("Error de conexión (" . $conn->connect_errno . "): " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>