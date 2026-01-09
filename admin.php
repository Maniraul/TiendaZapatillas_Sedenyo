<?php
session_start();
require_once 'config/db.php';

// Seguridad: Si no eres admin, fuera
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: index.php");
    exit();
}

// --- lógica de productos
if (isset($_GET['borrar_prod'])) {
    $id = $_GET['borrar_prod'];
    $conexion->query("DELETE FROM productos WHERE id=$id");
    header("Location: admin.php");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear_producto'])) {
    $nombre = $_POST['nombre'];
    $desc = $_POST['descripcion'];
    $precio = $_POST['precio'];
    // Insertamos producto
    $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen) VALUES ('$nombre', '$desc', '$precio', 'zapatilla_generica.png')";
    $conexion->query($sql);
}

// --- lógica de usuarios
if (isset($_GET['borrar_user'])) {
    $id = $_GET['borrar_user'];
    // Evitar borrarse a uno mismo
    if ($id != $_SESSION['id']) {
        $conexion->query("DELETE FROM usuarios WHERE id=$id");
    }
    header("Location: admin.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Davante</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #f9f9f9; }
        .container { max-width: 1200px; margin: auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        h1, h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #007bff; color: white; }
        .form-crear { background: white; padding: 20px; border-radius: 5px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        input { padding: 8px; margin: 5px 0; width: 100%; box-sizing: border-box; }
        button { padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; width: 100%; }
        .btn-borrar { background: #dc3545; color: white; text-decoration: none; padding: 5px 10px; border-radius: 3px; font-size: 0.9em; }
        .alerta { background: #fff3cd; padding: 10px; border: 1px solid #ffeeba; margin-bottom: 20px; }
    </style>
</head>
<body>
    <h1>Panel de Administración</h1>
    <a href="index.php">⬅ Volver a la Tienda</a>
    <hr>

    <div class="container">
        <div>
            <h2>👟 Gestión de Productos</h2>
            
            <div class="form-crear">
                <h3>Nuevo Producto</h3>
                <form method="POST">
                    <input type="text" name="nombre" placeholder="Nombre zapatilla" required>
                    <input type="text" name="descripcion" placeholder="Descripción breve">
                    <input type="number" step="0.01" name="precio" placeholder="Precio (€)" required>
                    <button type="submit" name="crear_producto">Guardar Producto</button>
                </form>
            </div>

            <table>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Acción</th>
                </tr>
                <?php
                $prods = $conexion->query("SELECT * FROM productos");
                while($p = $prods->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $p['nombre']; ?></td>
                    <td><?php echo $p['precio']; ?> €</td>
                    <td>
                        <a href="admin.php?borrar_prod=<?php echo $p['id']; ?>" class="btn-borrar" onclick="return confirm('¿Borrar zapatilla?')">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div>
            <h2>👥 Gestión de Usuarios</h2>
            <div class="alerta">
                Aquí puedes eliminar clientes, pero no puedes borrar tu propia cuenta de administrador.
            </div>
            <table>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Acción</th>
                </tr>
                <?php
                $users = $conexion->query("SELECT * FROM usuarios");
                while($u = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $u['nombre']; ?></td>
                    <td><?php echo $u['email']; ?></td>
                    <td>
                        <span style="color: <?php echo $u['rol']=='admin' ? 'orange' : 'green'; ?>">
                            <?php echo strtoupper($u['rol']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($u['id'] != $_SESSION['id']): ?>
                            <a href="admin.php?borrar_user=<?php echo $u['id']; ?>" class="btn-borrar" onclick="return confirm('¿Borrar usuario?')">Eliminar</a>
                        <?php else: ?>
                            <small>Actual</small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>