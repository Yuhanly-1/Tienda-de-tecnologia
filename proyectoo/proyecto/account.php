<?php 
session_start(); 
if(isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    $username = "Invitado";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Header.css">
    <style>
        /* Estilos adicionales aquí */
        .welcome-text {
            margin-bottom: 20px;
        }

        .grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }

        .grid-item {
            width: calc(33.33% - 20px);
            margin: 10px;
            padding: 20px;
            border: 1px solid #ccc;
            text-align: center;
        }
    </style>
</head>
<body>

<encabezado>
    <a href="#" class="NomEmpresa"
    >

        <img src="IMAGENES\Logotipo de servicio técnico espacial azul.png" alt="#" class="logo">
    </a>
    <a href="index.php" class="NomEmpresa">TechnoTriunfo</a>
    <div id="search-bar-container">
        <label for="search-bar" id="search-label"></label>
    </div>

    <div class="menu-container">
        <?php if (isset($_SESSION['username'])): ?>
            <a href="logout.php"><boton id="account-btn">Cerrar Sesión</boton></a>
        <?php else: ?>
            <a href="login.php"><boton id="account-btn">Iniciar Sesión</boton></a>
        <?php endif; ?>
        <a href="Sobre-nosotros.php"><boton id="sobre-nosotros-btn">Sobre Nosotros</boton></a>
        <a href="contacto.php"><boton id="contacto-btn">Contacto</boton></a>
        <a href="productos.php"><boton id="productos-btn">Productos</boton></a>
    </div>
</encabezado>

<header class="cabecera">
    <div class="welcome-text">
        <?php if (isset($_SESSION['username'])): ?>
            <a h2>Bienvenido, <?php echo $username; ?>!
        </h2>
        </a>
        <?php else: ?>
            <h2>Bienvenido, <?php echo $username = "Invitado";  ?></h2>
        <?php endif; ?>
    </div>
</header>


<section>
    <h1>Partes de la página para visitar</h1>
    <div class="grid">
        <div class="grid-item">
            <h3>Perfil</h3>
            <p>Actualiza tus datos personales.</p>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="perfil.php">Ir al perfil</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión para ver</a>
            <?php endif; ?>
        </div>
        <div class="grid-item">
            <h3>Configuración</h3>
            <p>Personaliza la configuración de tu cuenta.</p>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="configuracion.php">Ir a configuración</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión para ver</a>
            <?php endif; ?>
        </div>
        <div class="grid-item">
            <h3>Historial de compras</h3>
            <p>Verifica las compras anteriores.</p>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="historial.php">Ver historial</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión para ver</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>
<link rel="stylesheet" href="css/principal.css">
<?php include('footer.php'); ?>
