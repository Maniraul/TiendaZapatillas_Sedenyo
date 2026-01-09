<?php
session_start();
require_once 'config/db.php';

// Consulta para obtener productos
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Davante</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .header { background: #333; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; margin-left: 20px;}
        .nav-links { margin-right: 20px; }
        .nav-links a { color: white; margin-left: 15px; text-decoration: none; font-weight: bold; }
        .nav-links span { color: #ccc; }
        
        .container { max-width: 1000px; margin: 20px auto; display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .producto { background: white; padding: 20px; border-radius: 5px; width: 250px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .precio { color: #d00; font-weight: bold; font-size: 1.2em; }
        .btn { background: #28a745; color: white; padding: 10px; text-decoration: none; display: block; margin-top: 10px; border-radius: 3px; }
        .btn-admin { background: #ffc107; color: #333; padding: 5px 10px; border-radius: 3px; margin-right: 10px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Zapatillas Davante</h1>
        <div class="nav-links">
            <?php if(isset($_SESSION['nombre'])): ?>
                <span>Hola, <?php echo $_SESSION['nombre']; ?></span>
                
                <?php if($_SESSION['rol'] == 'admin'): ?>
                    <a href="admin.php" class="btn-admin">⚙️ Panel Admin</a>
                <?php endif; ?>

                <a href="logout.php" style="color: #ff6b6b;">Cerrar Sesión</a>
            <?php else: ?>
                <a href="login.php">Iniciar Sesión</a>
                <a href="registro.php">Registrarse</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <?php
        if ($resultado->num_rows > 0) {
            while($row = $resultado->fetch_assoc()) {
                echo '<div class="producto">';
                echo '<h3>' . $row["nombre"] . '</h3>';
                echo '<p>' . $row["descripcion"] . '</p>';
                echo '<p class="precio">' . $row["precio"] . ' €</p>';
                
                // Si está logueado, el botón lleva a carrito.php con el ID del producto
                if(isset($_SESSION['id'])) {
                    echo '<a href="carrito.php?add=' . $row['id'] . '" class="btn">Añadir al Carrito</a>';
                } else {
                    echo '<a href="login.php" class="btn" style="background:#666">Loguéate para comprar</a>';
                }
                echo '</div>';
            }
        } else {
            echo "<p>No hay productos disponibles.</p>";
        }
        ?>
    </div>

</body>
</html>