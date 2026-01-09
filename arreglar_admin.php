<?php
require_once 'config/db.php';

// Definir nueva contraseña para el admin
$password_nueva = 'admin123';

// Encriptar la nueva contraseña
$password_encriptada = password_hash($password_nueva, PASSWORD_DEFAULT);

// Actualizar la contraseña en la bd
$email = 'admin@davante.com';
$sql = "UPDATE usuarios SET password = '$password_encriptada' WHERE email = '$email'";

if ($conexion->query($sql) === TRUE) {
    echo "<h1>¡Arreglado!</h1>";
    echo "<p>La contraseña del administrador se ha restablecido correctamente.</p>";
    echo "<p>Usuario: <b>admin@davante.com</b></p>";
    echo "<p>Contraseña: <b>admin123</b></p>";
    echo "<br><a href='login.php'>Ir a Iniciar Sesión</a>";
} else {
    echo "Error al actualizar: " . $conexion->error;
}
?>