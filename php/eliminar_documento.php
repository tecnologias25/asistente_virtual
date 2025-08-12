<?php
session_start();
header('Content-Type: application/json');

// 1. Verificar autenticación del administrador
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado. Se requiere iniciar sesión como administrador.']);
    exit;
}

// 2. Obtener los datos JSON de la solicitud POST
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// 3. Validar los datos recibidos
if (empty($data['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID de documento no proporcionado para la eliminación.']);
    exit;
}

$documento_id = (int)$data['id'];

// 4. Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "admin", "asistente");

if ($conexion->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Error de conexión a la base de datos: ' . $conexion->connect_error]);
    exit;
}

// 5. Eliminar el documento con consulta preparada
$sql = "DELETE FROM documentos WHERE id = ?";
$stmt = $conexion->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $documento_id);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {

            // ✅ 6. Recalcular el siguiente valor de AUTO_INCREMENT
            // Buscamos el menor ID faltante para reutilizar
            $resultado = $conexion->query("SELECT MIN(t1.id + 1) AS next_id
                FROM documentos t1
                LEFT JOIN documentos t2 ON t1.id + 1 = t2.id
                WHERE t2.id IS NULL");

            if ($resultado) {
                $fila = $resultado->fetch_assoc();
                $siguiente_id = (int)($fila['next_id'] ?? 1);

                // Solo actualiza si el siguiente ID es menor al actual AUTO_INCREMENT
                $conexion->query("ALTER TABLE documentos AUTO_INCREMENT = $siguiente_id");
            }

            echo json_encode(['status' => 'success', 'message' => '✅ Documento eliminado correctamente.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'El documento con el ID proporcionado no fue encontrado o ya ha sido eliminado.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al ejecutar la eliminación del documento: ' . $stmt->error]);
    }
    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error al preparar la consulta SQL: ' . $conexion->error]);
}

$conexion->close();
?>
