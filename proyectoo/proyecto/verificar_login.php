<?php
// Iniciar la sesión al principio para evitar errores de "headers already sent"
session_start();

// --- CONFIGURACIÓN LOCAL ---
$servername = "localhost";
$username_db = "root"; 
$password_db = "1234"; 
$database = "LOGIN_Y_REGISTRO"; // Tu base de datos local

// Crear conexión
$conn = new mysqli($servername, $username_db, $password_db, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

// Verificar si se ha enviado el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos y escapar caracteres para seguridad básica
    $usernameOrEmail = $conn->real_escape_string($_POST['username_or_email']);
    $password_input = $_POST['password'];

    // Consulta SQL para verificar el usuario
    $sql = "SELECT * FROM Usuario WHERE Username='$usernameOrEmail' OR Email='$usernameOrEmail'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Verificar la contraseña usando el hash
        if (password_verify($password_input, $row['Password'])) {
            // Inicio de sesión exitoso
            $_SESSION['username'] = $row['Username'];
            $_SESSION['UserID'] = $row['UserID']; // Guardamos el ID para las reservaciones
            
            $conn->close();
            header("Location: account.php");
            exit();
        } else {
            // Contraseña incorrecta
            $conn->close();
            header("Location: login.php?error_message=Contraseña+incorrecta.");
            exit();
        }
    } else {
        // Usuario no encontrado
        $conn->close();
        header("Location: login.php?error_message=El+usuario+o+email+no+existe.");
        exit();
    }
}

// Si se accede al archivo sin POST, cerrar y redirigir
$conn->close();
header("Location: login.php");
exit();
?>