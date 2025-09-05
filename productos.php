<?php
include 'conexion.php';

$categoria_id = isset($_GET['categoria']) ? $_GET['categoria'] : '';

// Obtener categorías para el menú
$sql_categorias = "SELECT * FROM categorias";
$result_categorias = $conexion->query($sql_categorias);

// Obtener productos
if ($categoria_id) {
    $sql_productos = "SELECT * FROM productos WHERE categoria_id = $categoria_id";
} else {
    $sql_productos = "SELECT * FROM productos";
}
$result_productos = $conexion->query($sql_productos);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - TECPCH</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <!-- Mismo header que index.php -->
    </header>

    <main>
        <h1>Nuestros Productos</h1>
        <div class="productos">
            <?php
            if ($result_productos->num_rows > 0) {
                while($row = $result_productos->fetch_assoc()) {
                    echo '<div class="producto">';
                    echo '<img src="' . $row['imagen'] . '" alt="' . $row['nombre'] . '">';
                    echo '<h3>' . $row['nombre'] . '</h3>';
                    echo '<p>' . $row['descripcion'] . '</p>';
                    echo '<p>Precio: S/ ' . $row['precio_soles'] . ' | $ ' . $row['precio_dolares'] . '</p>';
                    echo '<a href="https://wa.me/51987654321?text=Estoy%20interesado%20en%20el%20producto:%20' . urlencode($row['nombre']) . '" target="_blank">Comprar por WhatsApp</a>';
                    echo '</div>';
                }
            } else {
                echo "No hay productos en esta categoría.";
            }
            ?>
        </div>
    </main>

    <footer>
        <!-- Mismo footer -->
    </footer>

    <!-- Botón de WhatsApp flotante -->
    <a href="https://wa.me/51987654321?text=Hola,%20estoy%20interesado%20en%20sus%20productos." class="whatsapp-float" target="_blank">
        <img src="whatsapp-icon.png" alt="WhatsApp">
    </a>
</body>
</html>