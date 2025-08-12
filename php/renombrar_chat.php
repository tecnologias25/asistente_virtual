<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = new mysqli("localhost", "root", "admin", "asistente");
    if ($conn->connect_error) {
        http_response_code(500);
        echo "Error de conexión";
        exit;
    }

    $id = intval($_POST['id']);
    $titulo = $conn->real_escape_string($_POST['titulo']);

    $sql = "UPDATE chats_guardados SET titulo = '$titulo' WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        echo "Título actualizado";
    } else {
        http_response_code(500);
        echo "Error al actualizar";
    }

    $conn->close();
}
?>
