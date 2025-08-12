<?php
$host = "localhost";
$usuario = "root";
$contrasena = "admin"; // cambia si tu contraseña de MySQL no está vacía
$base_de_datos = "asistente";

$conn = new mysqli($host, $usuario, $contrasena, $base_de_datos);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
