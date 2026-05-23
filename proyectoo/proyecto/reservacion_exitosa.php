<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservación Exitosa</title>
    <link rel="stylesheet" href="css/reservacion.css">
</head>

<body>

    <?php session_start(); ?>

    <encabezado>
        <link rel="stylesheet" href="css/Header.css">
        <a href="#" class="NomEmpresa">
            <img src="IMAGENES\logo de la empresa.jpg" alt="#" class="logo">
        </a>
        <a href="index.php" class="NomEmpresa">TecnoTriunfo</a>
        <div id="search-bar-container">
            <label for="search-bar" id="search-label"></label>
        </div>

        <div class="menu-container">
            <?php if (isset($_SESSION['username'])): ?>
            <a href="account.php">
                <boton id="account-btn"><?php echo $_SESSION['username']; ?></boton>
            </a>
            <?php else: ?>
            <a href="login.php">
                <boton id="account-btn">Cuenta</boton>
            </a>
            <?php endif; ?>
            <a href="Sobre-nosotros.php">
                <boton id="sobre-nosotros-btn">Sobre Nosotros</boton>
            </a>
            <a href="contacto.php">
                <boton id="contacto-btn">Contacto</boton>
            </a>
            <a href="productos.php">
                <boton id="productos-btn">Productos</boton>
            </a>
        </div>
    </encabezado>
    <div class="container">
        <h1>¡Reservación Exitosa!</h1>
        <p>Tu reservación se ha realizado correctamente.</p>
        <p>Gracias por elegirnos.</p>
        <a href="index.php">Volver a la página principal</a>
    </div>
    <?php include ('footer.php')?>