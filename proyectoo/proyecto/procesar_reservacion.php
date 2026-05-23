<?php
session_start();

// --- CONFIGURACIÓN LOCAL ---
$servername = "localhost";
$username = "root"; 
$password = "1234"; 
$database = "LOGIN_Y_REGISTRO"; 

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

// Verificar que el usuario esté logueado
if (!isset($_SESSION['UserID'])) {
    die("Debes iniciar sesión para realizar una reservación.");
}

$id_usuario = $_SESSION['UserID']; // Obtenemos el ID del usuario de la sesión

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id_producto"])) {
    
    // Escapar el ID del producto para seguridad
    $id_producto = $conn->real_escape_string($_POST["id_producto"]); 

    // 1. Verificar disponibilidad de stock
    $sql_disponibilidad = "SELECT stock FROM productos WHERE id_producto = $id_producto";
    $resultado_disponibilidad = $conn->query($sql_disponibilidad);
    
    if ($resultado_disponibilidad && $fila_disponibilidad = $resultado_disponibilidad->fetch_assoc()) {
        $stock_disponible = $fila_disponibilidad["stock"];

        if ($stock_disponible > 0) {
            // 2. Verificar si el usuario ya reservó este producto (evitar duplicados)
            // Nota: Asegúrate que en tu tabla 'reservaciones' la columna se llame 'UserID' o 'id_usuario'
            $sql_verificar = "SELECT * FROM reservaciones WHERE UserID = $id_usuario AND id_producto = $id_producto";
            $resultado_verificar = $conn->query($sql_verificar);

            if ($resultado_verificar->num_rows == 0) {
                // 3. Insertar la reservación
                $fecha_reservacion = date('Y-m-d'); 
                $fecha_expiracion = date('Y-m-d', strtotime('+7 days')); 

                $sql_insertar = "INSERT INTO reservaciones (UserID, id_producto, fecha_reservacion, fecha_expiracion)
                                VALUES ($id_usuario, $id_producto, '$fecha_reservacion', '$fecha_expiracion')";

                if ($conn->query($sql_insertar)) {
                    // Opcional: Podrías restar 1 al stock aquí
                    // $conn->query("UPDATE productos SET stock = stock - 1 WHERE id_producto = $id_producto");
                    
                    header("Location: reservacion_exitosa.php");
                    exit();
                } else {
                    echo "Error al guardar la reservación: " . $conn->error;
                }
            } else {
                echo "Ya tienes una reservación activa para este producto.";
            }
        } else {
            echo "Lo sentimos, este producto se encuentra agotado.";
        }
    } else {
        echo "El producto no existe.";
    }
}

// Cierra la conexión
$conn->close();
?>