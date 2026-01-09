<?php
// config/db.php
$host = "localhost";
$user = "root";       
$password = "";       
$dbname = "davante_zapatillas";

// Conexión
$conexion = new mysqli($host, $user, $password, $dbname);

// Verificar errores
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Para que salgan bien las tildes y ñ
$conexion->set_charset("utf8");
?>