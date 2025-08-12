<?php
session_start();
header('Content-Type: application/json'); // Indicar que la respuesta es JSON

// Función para escribir en el log
function logAction($message) {
    $logFile = __DIR__ . '/../logs/admin_actions.log'; // Ruta al archivo de log (ajusta según sea necesario)
    $timestamp = date('Y-m-d H:i:s');
    $logEntry = "[$timestamp] [ADMIN_ID: " . ($_SESSION['admin_id'] ?? 'N/A') . "] $message\n";

    // Asegurarse de que la carpeta de logs exista
    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true); // Crea la carpeta con permisos de escritura
    }

    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}


// Verificar que el usuario ha iniciado sesión como administrador
if (!isset($_SESSION['admin_id'])) {
    logAction("Intento de acceso denegado a editar_documento.php (no logeado).");
    echo json_encode(["status" => "error", "message" => "Acceso denegado. No has iniciado sesión."]);
    exit;
}

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "admin", "asistente");
if ($conexion->connect_error) {
    logAction("Error de conexión con la base de datos en editar_documento.php: " . $conexion->connect_error);
    echo json_encode(["status" => "error", "message" => "Error de conexión con la base de datos."]);
    exit;
}

// Leer la entrada JSON
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

// Obtener datos antiguos antes de la actualización para el log
$old_data = null;
if (isset($input['id']) && is_numeric($input['id'])) {
    $stmt_old = $conexion->prepare("SELECT nombre, palabras_clave, url_descarga FROM documentos WHERE id = ?");
    $stmt_old->bind_param("i", $input['id']);
    $stmt_old->execute();
    $result_old = $stmt_old->get_result();
    if ($result_old->num_rows > 0) {
        $old_data = $result_old->fetch_assoc();
    }
    $stmt_old->close();
}


// Verificar que se recibió un ID de documento válido y los datos
$documento_id = $input['id'] ?? null;
$nuevo_nombre = $input['nombre'] ?? '';
$nuevas_palabras_clave = $input['palabras_clave'] ?? '';
$nueva_url_descarga = $input['url_descarga'] ?? '';

// Validaciones básicas
if (!isset($documento_id) || !is_numeric($documento_id) || empty($nuevo_nombre) || empty($nuevas_palabras_clave) || empty($nueva_url_descarga)) {
    logAction("Intento de edición de documento fallido: Datos de documento inválidos o incompletos. ID: $documento_id");
    echo json_encode(["status" => "error", "message" => "Datos de documento inválidos o incompletos."]);
    $conexion->close();
    exit;
}

// Preparar la consulta UPDATE
$stmt = $conexion->prepare("UPDATE documentos SET nombre = ?, palabras_clave = ?, url_descarga = ? WHERE id = ?");
$stmt->bind_param("sssi", $nuevo_nombre, $nuevas_palabras_clave, $nueva_url_descarga, $documento_id);

if ($stmt->execute()) {
    $logMessage = "Documento ID $documento_id actualizado.";
    if ($old_data) {
        $logMessage .= " Cambios: ";
        if ($old_data['nombre'] !== $nuevo_nombre) {
            $logMessage .= "Nombre: '" . $old_data['nombre'] . "' -> '" . $nuevo_nombre . "'; ";
        }
        if ($old_data['palabras_clave'] !== $nuevas_palabras_clave) {
            $logMessage .= "Palabras Clave: '" . $old_data['palabras_clave'] . "' -> '" . $nuevas_palabras_clave . "'; ";
        }
        if ($old_data['url_descarga'] !== $nueva_url_descarga) {
            $logMessage .= "URL Descarga: '" . $old_data['url_descarga'] . "' -> '" . $nueva_url_descarga . "'; ";
        }
    } else {
        $logMessage .= " (No se encontraron datos antiguos para comparar).";
    }
    logAction($logMessage);
    echo json_encode(["status" => "success", "message" => "Documento actualizado con éxito."]);
} else {
    logAction("Error al actualizar el documento ID $documento_id: " . $stmt->error);
    echo json_encode(["status" => "error", "message" => "Error al actualizar el documento: " . $stmt->error]);
}

$stmt->close();
$conexion->close();
exit;
?>