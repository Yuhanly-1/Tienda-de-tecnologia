<?php
session_start();

// Configuración Local
$servername = "localhost";
$username = "root"; 
$password_db = "1234"; 
$database = "LOGIN_Y_REGISTRO";

// Crear conexión
$conn = new mysqli($servername, $username, $password_db, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

// Procesar el Login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usernameOrEmail = $_POST['username_or_email'];
    $password_input = $_POST['password'];

    // Consulta preparada
    $stmt = $conn->prepare("SELECT * FROM Usuario WHERE Username=? OR Email=?");
    $stmt->bind_param("ss", $usernameOrEmail, $usernameOrEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Verificar contraseña con el hash de la BD
        if (password_verify($password_input, $row['Password'])) {
            $_SESSION['username'] = $row['Username'];
            $_SESSION['UserID'] = $row['UserID']; // IMPORTANTE: Guardamos el ID para las reservaciones
            
            $stmt->close();
            $conn->close();
            header("Location: account.php");
            exit();
        }
    }
    
    // Si falla, redirigir con error (a sí mismo)
    $stmt->close();
    $conn->close();
    header("Location: login.php?error_message=Credenciales+incorrectas.");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <title>Inicio de Sesión Local</title>
</head>

<body>
    <img class="wave" src="img/wave.png">
    <div class="container">
        <div class="img">
            <img src="img/bg.svg">
        </div>
        <div class="login-content">
            <form action="login.php" method="post">
                <img src="img/avatar.svg">
                <h2 class="title">INICIO DE SESIÓN</h2>
                
                <div class="input-div one">
                    <div class="i"><i class="fas fa-user"></i></div>
                    <div class="div">
                        <h5>Nombre de usuario o Email</h5>
                        <input id="username_or_email" type="text" class="input" name="username_or_email" required autocomplete="off">
                    </div>
                </div>

                <div class="input-div pass">
                    <div class="i"><i class="fas fa-lock"></i></div>
                    <div class="div">
                        <h5>Contraseña</h5>
                        <input type="password" class="input" name="password" required autocomplete="off">
                    </div>
                </div>

                <input class="btn" type="submit" value="INICIAR SESION">

                <?php
                if (isset($_GET['error_message'])) {
                    echo '<div style="color:red; margin-bottom:10px;">' . htmlspecialchars($_GET['error_message']) . '</div>';
                }
                ?>

                <a class="font-italic isai5" href="registro.php">¿No tienes una cuenta? Regístrate aquí!</a>
                <a class="font-italic isai5" href="account.php">Continuar sin iniciar sesión</a>
            </form>
        </div>
    </div>

    <script src="js/fontawesome.js"></script>
    <script src="js/main.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>
</body>

</html>

