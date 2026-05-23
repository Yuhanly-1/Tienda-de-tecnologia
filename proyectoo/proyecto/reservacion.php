<?php
session_start();

// 1. Verificar si el usuario está autenticado
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// 2. Verificar si se recibió el ID del producto por GET
if(!isset($_GET["id"])) {
    echo "ID de producto no especificado.";
    exit();
}

// --- CONFIGURACIÓN LOCAL ---
$servername = "localhost";
$username_db = "root"; 
$password_db = "1234"; 
$database = "LOGIN_Y_REGISTRO"; 

// Crear conexión
$conn = new mysqli($servername, $username_db, $password_db, $database);

if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

// Obtener datos de la sesión y URL
$username_session = $_SESSION['username'];
$id_producto = $_GET["id"];

// 3. Obtener los detalles del producto
$sql = "SELECT * FROM productos WHERE id_producto = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$resultados = $stmt->get_result();

if(!$resultados || $resultados->num_rows === 0) {
    echo "Producto no encontrado.";
    exit();
}

$fila = $resultados->fetch_assoc();

// 4. Lógica de Inserción de Reserva (Se ejecuta al cargar la página)
$fecha_reservacion = date('Y-m-d'); 
$fecha_expiracion = date('Y-m-d', strtotime('+7 days')); 

// Nota: Usamos una subconsulta para obtener el UserID basado en el nombre de usuario de la sesión
$sql_insertar = "INSERT INTO reservaciones (UserID, id_producto, fecha_reservacion, fecha_expiracion)
                 VALUES ((SELECT UserID FROM Usuario WHERE Username = ?), ?, ?, ?)";

$stmt_insert = $conn->prepare($sql_insertar);

if ($stmt_insert === false) {
    die("Error al preparar la inserción: " . $conn->error);
}

$stmt_insert->bind_param("siss", $username_session, $id_producto, $fecha_reservacion, $fecha_expiracion);
$stmt_insert->execute();

// Si la reserva fue exitosa, no mostramos error, solo continuamos para mostrar el HTML
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservación - TechnoTriunfo</title>
    <link rel="stylesheet" href="css/reservacion.css">
    <link rel="stylesheet" href="css/Header.css">
</head>
<body>
    <header>
      
    <encabezado>
<link rel="stylesheet" href="css/Header.css">
<a href="#" class="NomEmpresa">
        <img src="IMAGENES\Logotipo de servicio técnico espacial azul.png" alt="#" class="logo">
    </a>
    <a href="index.php" class="NomEmpresa">TechnoTriunfo</a>
    <div id="search-bar-container">
        <label for="search-bar" id="search-label"></label>
    </div>

    <div class="menu-container">
        <?php if (isset($_SESSION['username'])): ?>
            <a href="account.php"><boton id="account-btn"><?php echo $_SESSION['username']; ?></boton></a>
        <?php else: ?>
            <a href="login.php"><boton id="account-btn">Cuenta</boton></a>
        <?php endif; ?>
        <a href="Sobre-nosotros.php"><boton id="sobre-nosotros-btn">Sobre Nosotros</boton></a>
        <a href="contacto.php"><boton id="contacto-btn">Contacto</boton></a>
        <a href="productos.php"><boton id="productos-btn">Productos</boton></a>
    </div>
</encabezado>
<encabezado2> 
    <div class="menu-container2">
        <boton2 id="laptops-btn" onclick=" window.location.href='Computadoras.php'">Computadoras</boton2>
        <boton2 id="audifonos-btn" onclick=" window.location.href='Audifonos.php'">Audifonos</boton2>
        <boton2 id="mouse-btn" onclick=" window.location.href='Mouse.php'">Mouse</boton2>
        <boton2 id="Teclados-btn" onclick=" window.location.href='Teclados.php'">Teclados</boton2>
        <boton2 id="Monitores-btn" onclick=" window.location.href='Monitores.php'">Monitores</boton2>
    </div>
</encabezado2>  
        </div>
    </header>



    <main class="contenedor">
        <h1>Detalles de tu Reservación</h1>

        <section class="producto">
            <article>
                <img src="<?php echo $fila['imagen_url']; ?>" alt="<?php echo $fila['nombre']; ?>" style="max-width: 300px;">
            </article>
            <aside>
                <h1><?php echo $fila['nombre']; ?></h1>
                <hr>
                <label><b>Precio: </b>
                    <p>$<?php echo number_format($fila['precio'], 2); ?></p>
                </label>

                <label><b>Categoría: </b>
                    <p><?php echo ucfirst($fila['categoria']); ?></p>
                </label>
                
                <label><b>Stock Disponible: </b>
                    <p><?php echo $fila['stock']; ?></p>
                </label>

                <?php if ($fila['categoria'] === "computadora"): ?>
                    <label><b>RAM:</b> <p><?php echo $fila['ram']; ?></p></label>
                    <label><b>Procesador:</b> <p><?php echo $fila['procesador']; ?></p></label>
                    <label><b>Gráfica:</b> <p><?php echo $fila['grafica']; ?></p></label>
                <?php endif; ?>

                <div style="margin-top: 20px; padding: 10px; background: #1c5c99; border-radius: 5px;">
                    <p><strong>Estado:</strong> ¡Reserva registrada temporalmente!</p>
                </div>
            </aside>
        </section>

        <div id="reservacion-form">
            <h1>PRÓXIMOS PASOS PARA VALIDAR</h1>
            <hr>
            <section class="datos">
                <h3>Para confirmar, deposita el 50% del costo a la cuenta: <strong>200010178634902</strong></h3>
                <p>Tienes <strong>48 horas</strong> para enviar el comprobante a: <strong>TechTriun@gmail.com</strong>. 
                De lo contrario, la reserva expirará automáticamente.</p>
            </section>
        </div>
    </main>

    <?php 
    $stmt->close();
    $stmt_insert->close();
    $conn->close();
    include('footer.php'); 
    ?>
    
    <script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>
</body>
</html>