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
        <a href="Sobre-nosotros.php"><boton id="sobre-nosotros-btn">Sobre Nosotros</boton></a>
        <a href="contacto.php"><boton id="contacto-btn">Contacto</boton></a>
        <a href="productos.php"><boton id="productos-btn">Productos</boton></a>
    </div>
</encabezado>

<div class="who-we-are-container">
    <img class="who-we-are-image" src="IMAGENES\Logotipo de servicio técnico espacial azul.png" alt="Quiénes somos">
    <div class="who-we-are-content">
        <h1>¡Bienvenidos a TecnoTriunfo!</h1>
        <p>Somos una microempresa con un gran espíritu emprendedor. Nos esforzamos por ofrecer una experiencia de compra inigualable, donde cada cliente se siente valorado y escuchado.</p>
        <h2>Nuestro compromiso</h2>
        <p>En TechnoTriunfo, estamos comprometidos a ser tu destino confiable para soluciones informáticas de vanguardia y periféricos de alta calidad. Nos enorgullece liderar la industria de ventas de computadoras, proporcionándote acceso a tecnología de punta que impulsa tu éxito en el mundo digital.</p>
        <h2>Explora Nuestro Catálogo Tecnológico</h2>
        <p><b>Computadoras para cada necesidad:</b> Nuestra selección incluye desde laptops elegantes y potentes, perfectas para profesionales en movimiento, hasta computadoras de escritorio robustas.</p>
    </div>
</div>

<script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>
  <link rel="stylesheet" href="css/sobre-nosotros.css">
  <?php include('footer.php'); ?>