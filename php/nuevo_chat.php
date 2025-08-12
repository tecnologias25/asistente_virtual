<?php
$conn = new mysqli("localhost", "root", "admin", "asistente");
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Crear nuevo chat con título genérico
$titulo = "Nuevo Chat"; // ✔️ Asegúrate de usar C mayúscula aquí
$stmt = $conn->prepare("INSERT INTO chats_guardados (titulo) VALUES (?)");
$stmt->bind_param("s", $titulo);
$stmt->execute();

$chat_id = $stmt->insert_id;
header("Location: asistente_virtual.php?chat_id=$chat_id");
exit;
?>
