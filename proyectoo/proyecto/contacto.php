 <body>
     <?php session_start(); 
?>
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

     <link rel="stylesheet" href="css/Contacto.css">
     <div class="Contacto-header">
         <br>
         <h1>¡Contactanos!</h1>
         <hr>
     </div>
     <section class="rs">
         <h2>¡Nuestras redes sociales!</h2>
         <div class="redes">
             <a href="https://www.facebook.com/profile.php?id=61558544081004&mibextid=LQQJ4d" target="_blank">

                 <img src="IMAGENES/facebook.png" alt="" class="imagen-redes">
             </a>
             <a href="https://wa.me/+18091237898" target="_blank">

                 <img src="IMAGENES/whatsapp.png" alt="" class="imagen-redes">
             </a>

             <a href="https://www.instagram.com/techno_triunfo/" target="_blank">

                 <img src="IMAGENES/instagram.png" alt="" class="imagen-redes">
             </a>
         </div>

     </section>

     <section>
         <h1>¡Ubicación!</h1>
         <iframe
             src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3767.3146637635!2d-70.5317847266267!3d19.22511344727801!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8eb02c9dafdaf789%3A0x15ba54d830981f50!2sViva%20Plaza%20Jiminian!5e0!3m2!1ses-419!2sdo!4v1706888957046!5m2!1ses-419!2sdo"
             width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
             referrerpolicy="no-referrer-when-downgrade"></iframe>
     </section>
     <section class="opinion">
         <div class="opinion">
             <h3>Danos tu opinion de tecno triunfo</h3>
             <div class="nombre-email">
                 <input type="text" placeholder="Nombre">
                 <input type="email" placeholder="Email">
             </div>
             <textarea class="opinion-textarea" placeholder="Escribe tu opinión aquí..."></textarea>
             <button class="Boton-enviar">Enviar</button>
         </div>
     </section>

     <script src="js/fontawesome.js"></script>
   <script src="js/main.js"></script>
   <script src="js/main2.js"></script>
   <script src="js/jquery.min.js"></script>
   <script src="js/bootstrap.js"></script>
   <script src="js/bootstrap.bundle.js"></script>

     <?php include('footer.php'); ?>