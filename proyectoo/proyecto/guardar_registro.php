<?php
// Configuración para entorno local (XAMPP/WAMP)
$servername = "localhost"; // O "127.0.0.1"
$username = "root";        // Usuario por defecto en local
$password = "1234";            // En XAMPP suele estar vacío
$database = "LOGIN_Y_REGISTRO";         // Asegúrate de crear esta BD en tu phpMyAdmin

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

// Verificar si se ha enviado el formulario de registro
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario y limpiarlos
    $username = clean_input($_POST['usuario']);
    $email = clean_input($_POST['email']);
    $password_raw = clean_input($_POST['password']);
    $telefono = clean_input($_POST['telefono']);
    $error_message = "";

    // Verificar si el usuario ya existe
    $sql_check_user = "SELECT * FROM Usuario WHERE Username='$username'";
    $result_user = $conn->query($sql_check_user);
    if ($result_user->num_rows > 0) {
        $error_message = "El nombre de usuario ya está registrado.";
    }

    // Verificar si el correo electrónico ya está registrado
    $sql_check_email = "SELECT * FROM Usuario WHERE Email='$email'";
    $result_email = $conn->query($sql_check_email);
    if ($result_email->num_rows > 0) {
        $error_message = "El correo electrónico ya está registrado.";
    }

    // Verificar si el número de teléfono ya está registrado
    $sql_check_telefono = "SELECT * FROM Usuario WHERE telefono='$telefono'";
    $result_telefono = $conn->query($sql_check_telefono);
    if ($result_telefono->num_rows > 0) {
        $error_message = "El número de teléfono ya está registrado.";
    }

    // Si no hay errores, procedemos con el registro
    if (empty($error_message)) {
        // Hash de la contraseña
        $hashed_password = password_hash($password_raw, PASSWORD_DEFAULT);

        // Consulta SQL
        $sql_insert = "INSERT INTO Usuario (Username, Password, Email, telefono, Role) 
                       VALUES ('$username', '$hashed_password', '$email', '$telefono', 'usuario')";

        if ($conn->query($sql_insert) === TRUE) {
            $conn->close();
            header("Location: login.php");
            exit();
        } else {
            $error_message = "Error al registrar usuario: " . $conn->error;
        }
    }
}

// Función para limpiar datos del formulario
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Cerrar conexión antes de redirigir si hay error
$conn->close();

// Redirigir a la página de registro con el mensaje de error
if (!empty($error_message)) {
    header("Location: registro.php?error_message=" . urlencode($error_message));
    exit();
}
?>