<?php
// --- CONFIGURACIÓN PARA ENTORNO LOCAL ---
$servername = "localhost"; // O "127.0.0.1"
$username = "root";        // Usuario estándar en XAMPP/WAMP
$password = "1234";            // Contraseña vacía por defecto en local
$database = "LOGIN_Y_REGISTRO";         // Asegúrate de que tu BD local se llame "tec"

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

// Iniciar sesión
session_start();

// Verificar si el usuario está autenticado
if(!isset($_SESSION['username'])) {
    // Si no está autenticado, redirigirlo a la página de inicio de sesión
    header("Location: login.php");
    exit();
}

// Verificar si se recibieron los datos necesarios para la inserción
if(isset($_POST["id_producto"]) && isset($_SESSION["UserID"])) {
    // Obtener los datos necesarios para la inserción
    $id_producto = $_POST["id_producto"];
    $UserID = $_SESSION["UserID"];
    $fecha_reservacion = date("Y-m-d"); // Obtener la fecha actual

    // Preparar la consulta SQL (Usando Prepared Statements, ¡excelente!)
    $sql = "INSERT INTO reservaciones (UserID, id_producto, fecha_reservacion) VALUES (?, ?, ?)";

    // Preparar la consulta
    $stmt = $conn->prepare($sql);

    // Verificar si la consulta se preparó correctamente
    if ($stmt === false) {
        die("Error al preparar la consulta: " . $conn->error);
    }

    // Enlazar los parámetros y ejecutar la consulta
    // "iis" significa: integer, integer, string
    $stmt->bind_param("iis", $UserID, $id_producto, $fecha_reservacion);
    
    if ($stmt->execute()) {
        // Verificar si la inserción fue exitosa
        if ($stmt->affected_rows > 0) {
            $stmt->close();
            $conn->close();
            header("Location: reservacion_exitosa.php");
            exit; 
        } else {
            echo "No se pudo realizar la reservación.";
        }
    } else {
        echo "Error al ejecutar la reservación: " . $stmt->error;
    }
}

// Cerrar conexión al final si no hubo redirección
$conn->close();
?>