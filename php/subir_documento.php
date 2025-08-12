<?php
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "admin", "asistente");
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "❌ Error al conectar con la base de datos"]);
    exit;
}

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

$nombre = $data['nombre'] ?? '';
$palabras_clave = $data['palabras_clave'] ?? '';
$url_descarga = $data['url_descarga'] ?? '';

if (empty($nombre) || empty($palabras_clave) || empty($url_descarga)) {
    echo json_encode(["status" => "error", "message" => "❌ Todos los campos son obligatorios."]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO documentos (nombre, palabras_clave, url_descarga) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nombre, $palabras_clave, $url_descarga);

if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "✅ Documento registrado correctamente."]);
} else {
    echo json_encode(["status" => "error", "message" => "❌ Error al registrar el documento: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
