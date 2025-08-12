<?php
$conn = new mysqli("localhost", "root", "admin", "asistente");
if ($conn->connect_error) {
    die("Conexión fallida");
}

$id = $_POST['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM chats_guardados WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Opcional: eliminar también los mensajes relacionados
    $stmt = $conn->prepare("DELETE FROM mensajes WHERE chat_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}
