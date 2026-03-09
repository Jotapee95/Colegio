<?php
// Estas dos líneas obligan a PHP a mostrar el error en pantalla si algo falla
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root"; 
$pass = "root"; // AQUÍ ESTABA EL FALLO. Ahora sí estamos usando tu contraseña.
$dbname = "colegio";

// mysqli es simplemente el "puente" que conecta PHP con tu base de datos
$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>
