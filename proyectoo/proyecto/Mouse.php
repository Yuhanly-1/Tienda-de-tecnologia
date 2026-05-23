<?php
// Iniciamos sesión para que el encabezado reconozca al usuario
session_start();

// --- CONFIGURACIÓN LOCAL ---
$servername = "localhost";
$username = "root"; 
$password = "1234"; 
$database = "LOGIN_Y_REGISTRO"; // Tu base de datos local sin prefijos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Productos - TechnoTriunfo</title>
    <link rel="stylesheet" href="css/productos.css">
    <link rel="stylesheet" href="css/productos.css">
    <link rel="stylesheet" href="css/Header.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
   
</head>
<body>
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

<main>
    <h1 class="titulo">Mouses</h1>
    <hr>
    
    <section class="productos">
        
    <?php
    $sql = "SELECT * FROM productos WHERE categoria = 'Mouse' ORDER BY precio DESC";
    $resultados = $conn->query($sql);

    if($resultados && $resultados->num_rows > 0){
        while($fila = $resultados->fetch_assoc()){
    ?>
    <article class="producto">
        <img class="imagen-incial" src="<?php echo $fila['imagen_url']; ?>" alt="<?php echo $fila["nombre"]; ?>">
        <h2><?php echo $fila["nombre"]; ?></h2>
        <p><strong>Stock:</strong> <?php echo $fila['stock']; ?></p>
        <hr>
        <p>
            <u>Precio: </u>$<?php echo number_format($fila["precio"], 2); ?>
        </p>
        
        <a class="btn" href="reservacion.php?id=<?php echo $fila["id_producto"]; ?>">
            <span>Reservar</span>
        </a>
    </article>
    <?php 
        } 
    } else {
        echo "<p>No se encontraron productos en esta categoría.</p>";
    }
    $conn->close();
    ?>
    </section>
</main>

<script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>
<?php include('footer.php'); ?>
</body>
</html>