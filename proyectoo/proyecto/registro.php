<?php
// --- CONFIGURACIÓN LOCAL ---
$servername = "localhost";
$username_db = "root"; 
$password_db = "1234"; 
$database = "LOGIN_Y_REGISTRO"; 

$conn = new mysqli($servername, $username_db, $password_db, $database);

if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = clean_input($_POST['usuario']);
    $email = clean_input($_POST['email']);
    $password = clean_input($_POST['password']);
    $telefono = clean_input($_POST['telefono']);

    // Validaciones de duplicados
    if ($conn->query("SELECT * FROM Usuario WHERE Username='$usuario'")->num_rows > 0) {
        $error_message .= "El nombre de usuario ya existe. ";
    }
    if ($conn->query("SELECT * FROM Usuario WHERE Email='$email'")->num_rows > 0) {
        $error_message .= "El correo ya está registrado. ";
    }
    if ($conn->query("SELECT * FROM Usuario WHERE telefono='$telefono'")->num_rows > 0) {
        $error_message .= "El teléfono ya está registrado.";
    }

    if (empty($error_message)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        // Ajustamos los nombres de columnas a los usados anteriormente (Username, Password, Email, telefono, Role)
        $sql_insert = "INSERT INTO Usuario (Username, Password, Email, telefono, Role) 
                       VALUES ('$usuario', '$hashed_password', '$email', '$telefono', 'usuario')";

        if ($conn->query($sql_insert) === TRUE) {
            $conn->close();
            header("Location: login.php?success=1");
            exit();
        } else {
            $error_message = "Error al registrar: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" type="text/css" href="css/login.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <title>Registro - TechnoTriunfo</title>
</head>

<body>
    <img class="wave" src="img/wave.png">
    <div class="container">
        <div class="img">
            <img src="img/bg.svg">
        </div>
        <div class="login-content">
            <form method="post" action="registro.php" onsubmit="return validarFormulario()">
                <img src="img/avatar.svg">
                <h2 class="title">REGISTRARSE</h2>
                
                <div class="input-div one">
                    <div class="i"><i class="fas fa-user"></i></div>
                    <div class="div">
                        <h5>Nombre de usuario</h5>
                        <input id="usuario" type="text" class="input" name="usuario" autocomplete="off" required>
                    </div>
                </div>

                <div class="input-div">
                    <div class="i"><i class="fas fa-envelope"></i></div>
                    <div class="div">
                        <h5>Correo electrónico</h5>
                        <input type="email" class="input" name="email" autocomplete="off" required>
                    </div>
                </div>

                <div class="input-div pass">
                    <div class="i"><i class="fas fa-lock"></i></div>
                    <div class="div">
                        <h5>Contraseña</h5>
                        <input type="password" class="input" name="password" autocomplete="off" required>
                    </div>
                </div>

                <div class="input-div">
                    <div class="i"><i class="fas fa-phone"></i></div>
                    <div class="div">
                        <h5>Número de teléfono</h5>
                        <input type="tel" class="input" name="telefono" autocomplete="off" required>
                    </div>
                </div>

                <input class="btn" type="submit" value="REGISTRARSE">
                
                <?php if (!empty($error_message)): ?>
                    <div style="color: red; margin-bottom: 10px;"><?php echo $error_message; ?></div>
                <?php endif; ?>

                <a class="font-italic isai5" href="login.php">¿Ya Tienes Cuenta? Inicia Sesión</a>
            </form>
        </div>
    </div>

    <script>
        function validarFormulario() {
            var usuario = document.getElementById("usuario").value;
            var email = document.getElementsByName("email")[0].value;
            var password = document.getElementsByName("password")[0].value;
            var telefono = document.getElementsByName("telefono")[0].value;

            if (usuario.trim() === '' || email.trim() === '' || password.trim() === '' || telefono.trim() === '') {
                alert('Por favor llene todos los campos.');
                return false;
            }
            return true;
        }
    </script>
    
      <script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>
</body>
</html>