<?php
// reiniciar_ids.php

$conn = new mysqli("localhost", "root", "admin", "asistente");
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Cambiar el valor del contador AUTO_INCREMENT (ejemplo: a 1)
$sql = "ALTER TABLE documentos AUTO_INCREMENT = 1";

if ($conn->query($sql) === TRUE) {
    echo "✅ AUTO_INCREMENT reiniciado correctamente (solo el contador, sin eliminar datos).";
} else {
    echo "❌ Error al reiniciar el AUTO_INCREMENT: " . $conn->error;
}

$conn->close();
?>
