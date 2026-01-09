<?php
session_start();
require_once 'config/db.php';

// Si no hay carrito en la sesión, crearlo
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Añadir al carrito
if (isset($_GET['add'])) {
    $id_producto = $_GET['add'];
    // Buscar datos del producto
    $sql = "SELECT * FROM productos WHERE id = $id_producto";
    $result = $conexion->query($sql);
    
    if ($result->num_rows > 0) {
        $producto = $result->fetch_assoc();
        // Añadir al array de sesión
        $_SESSION['carrito'][] = $producto;
    }
    header("Location: carrito.php"); 
    exit();
}

// Vaciar carrito
if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    header("Location: carrito.php");
    exit();
}

// Finalizar compra
$mensaje = "";
if (isset($_GET['finalizar']) && !empty($_SESSION['carrito'])) {
    if (!isset($_SESSION['id'])) {
        // Si no está logueado, al login
        header("Location: login.php");
        exit();
    }

    $total = 0;
    foreach ($_SESSION['carrito'] as $p) {
        $total += $p['precio'];
    }
    
    $id_usuario = $_SESSION['id'];
    // Guardar el pedido en la bd
    $sql_pedido = "INSERT INTO pedidos (usuario_id, total) VALUES ('$id_usuario', '$total')";
    
    if ($conexion->query($sql_pedido)) {
        $_SESSION['carrito'] = []; 
        $mensaje = "¡Compra realizada con éxito! Tu pedido ha sido registrado.";
    } else {
        $mensaje = "Error al procesar el pedido.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - Davante</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f4f4f4; text-align: center; }
        .container { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; }
        .total { font-size: 1.5em; font-weight: bold; margin: 20px 0; color: #333; }
        .btn { padding: 10px 20px; text-decoration: none; color: white; border-radius: 3px; display: inline-block; margin: 5px; }
        .btn-seguir { background: #007bff; }
        .btn-vaciar { background: #dc3545; }
        .btn-pagar { background: #28a745; font-size: 1.2em; }
        .exito { background: #d4edda; color: #155724; padding: 15px; border: 1px solid #c3e6cb; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛒 Tu Carrito de Compra</h1>

        <?php if($mensaje): ?>
            <div class="exito"><?php echo $mensaje; ?></div>
            <br>
            <a href="index.php" class="btn btn-seguir">Volver a la Tienda</a>
        <?php else: ?>

            <?php if (empty($_SESSION['carrito'])): ?>
                <p>El carrito está vacío.</p>
                <a href="index.php" class="btn btn-seguir">Ver Productos</a>
            <?php else: ?>
                <table>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                    </tr>
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['carrito'] as $prod): 
                        $total += $prod['precio'];
                    ?>
                    <tr>
                        <td><?php echo $prod['nombre']; ?></td>
                        <td><?php echo $prod['precio']; ?> €</td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <div class="total">Total a pagar: <?php echo $total; ?> €</div>

                <a href="index.php" class="btn btn-seguir">Seguir comprando</a>
                <a href="carrito.php?vaciar=true" class="btn btn-vaciar">Vaciar Carrito</a>
                <a href="carrito.php?finalizar=true" class="btn btn-pagar">✅ Confirmar Compra</a>
            <?php endif; ?>
            
        <?php endif; ?>
    </div>
</body>
</html>