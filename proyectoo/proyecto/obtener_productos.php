<?php
// --- CONFIGURACIÓN LOCAL ---
$servername = "localhost";
$username = "root"; 
$password = "1234"; 
$database = "LOGIN_Y_REGISTRO"; 

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Verificar la conexión
if ($conn->connect_error) {
    die('Error de conexión local: ' . $conn->connect_error);
}

// Consulta SQL inicial para seleccionar todos los productos
$sql = "SELECT * FROM productos";

// Verificar si se ha proporcionado una categoría a través de $_GET
if(isset($_GET["categoria"])) {
    // Escapar el dato para evitar inyecciones SQL incluso en local
    $categoria = $conn->real_escape_string($_GET["categoria"]);
    // Agregar condición WHERE
    $sql .= " WHERE categoria = '$categoria'";
}

$result = $conn->query($sql);

// Importante: Asegúrate de que la ruta al CSS sea correcta en tu carpeta local
echo '<link rel="stylesheet" href="css/productos.css">';

if ($result && $result->num_rows > 0) {
    while ($fila = $result->fetch_assoc()) {
?>
        <div class="producto" data-type="<?php echo htmlspecialchars($fila['categoria']); ?>">
            <?php if(isset($fila['imagen_url'])): ?>
                <img src="<?php echo $fila['imagen_url']; ?>" alt="<?php echo $fila['nombre']; ?>" style="width:100%; max-width:200px;">
            <?php endif; ?>

            <h3><?php echo htmlspecialchars($fila['nombre']); ?></h3>
            <p><strong>Precio:</strong> $<?php echo number_format($fila['precio'], 2); ?></p>
            <p><strong>Stock:</strong> <?php echo $fila['stock']; ?></p>
            
            <a href="reservacion.php?id=<?php echo $fila['id_producto']; ?>" class="btn-reservar">Reservar</a>
        </div>
<?php
    }
} else {
    echo "<p>No se encontraron productos en la categoría seleccionada.</p>";
}

// Cerrar la conexión
$conn->close();
?>