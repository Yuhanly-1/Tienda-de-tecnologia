<!DOCTYPE html>
<html lang="es">

<body>

    <?php session_start(); ?>

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Tu enlace al archivo CSS -->
        <link rel="stylesheet" href="css/Header.css">
        <link rel="shortcut icon" type="image/png" href="IMAGENES\Logotipo de servicio técnico espacial azul.png">

    </head>

    <body>
        <encabezado>
            <a href="#" class="NomEmpresa">
                <img src="IMAGENES\Logotipo de servicio técnico espacial azul.png" alt="#" class="logo">
            </a>
            <a href="index.php" class="NomEmpresa">TechnoTriunfo</a>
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

        <header class="cabecera">
            <h2>Bienvenidos a TechnoTriunfo!</h2>
            <p>Explora los diferentes productos disponibles y encuentra el mejor para ti!.</p>
            <a href="productos.php">Ir a explorar</a>
        </header>

        <section>
            <h1 class="titulogrid">Productos Destacados</h1>
            <div class="grid">

                <div class="product" data-producto="Lenovo IdeaPad Gaming">
                    <a href="reservacion.php?id=6">
                        <img src="https://th.bing.com/th/id/OIP.bqsqgwLzxCP5Cc0qOvEGeAHaFj?w=255&h=191&c=7&r=0&o=5&pid=1.7"
                            alt="Product 1">
                    </a>


                </div>
                <div class="product" data-producto="Sony WH-1000XM4 Wireless Noise-Cancelling Headphones">
                    <a href="reservacion.php?id=8">
                        <img src="https://th.bing.com/th/id/OIP.zYL9rxkCyKVTi0CGoADCqwHaD4?rs=1&pid=ImgDetMain"
                            alt="Product 2">
                    </a>
                </div>
                <div class="product" data-producto="Acer Nitro XV273K">
                    <a href="reservacion.php?id=13">
                        <img src="https://th.bing.com/th/id/R.b38aba6d6e7e0e47433aede0661e367e?rik=CqiPilXHg%2bAQyA&pid=ImgRaw&r=0"
                            alt="Product 3">
                    </a>
                </div>


            </div>
        </section>

        <section class="main">

          
            <section class="categories-section">
                <h2>Categorías</h2>
                <div class="categories-circle">

                    <div class="category-circle" id="mouse-category">
                        <div class="circle-wrapper">
                            <img src="IMAGENES\mouse.jfif" alt="" class="zoom-image">
                        </div>
                        <p>Mouse</p>
                    </div>

                    <div class="category-circle" id="laptops-category">
                        <div class="circle-wrapper">
                            <img src="IMAGENES\laptops.jfif" alt="laptops-btn" class="zoom-image">
                        </div>
                        <p>Laptops</p>
                    </div>

                    <div class="category-circle" id="teclados-category">
                        <div class="circle-wrapper">
                            <img src="IMAGENES\teclado.jfif" alt="" class="zoom-image">
                        </div>
                        <p>Teclados</p>
                    </div>

                    <div class="category-circle" id="monitores-category">
                        <div class="circle-wrapper">
                            <img src="IMAGENES\monitores.jfif" alt="" class="zoom-image">
                        </div>
                        <p>Monitores</p>
                    </div>

                    <div class="category-circle" id="audifonos-category">
                        <div class="circle-wrapper">
                            <img src="IMAGENES\audifonos.jpg" alt="" class="zoom-image">
                        </div>
                        <p>Audífonos</p>
                    </div>
                </div>
            </section>


        </section>

        <script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>

        <?php include('footer.php'); ?>
        <link rel="stylesheet" href="css/principal.css">
        <script src="js/body.js"></script>