<?php
session_start(); // Inicia la sesión para acceder a las variables de sesión

// Configura la cabecera para indicar que la respuesta será en formato JSON
header('Content-Type: application/json');

// 1. Verificar autenticación del administrador
// Si la sesión 'admin_id' no está establecida, el usuario no ha iniciado sesión.
// Se envía un mensaje de error JSON y se termina la ejecución.
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Acceso denegado. Se requiere iniciar sesión como administrador.']);
    exit;
}

// 2. Conexión a la base de datos
// Asegúrate de que estos credenciales (localhost, root, admin, asistente) son correctos para tu base de datos.
$conexion = new mysqli("localhost", "root", "admin", "asistente");

// Verificar si la conexión a la base de datos falló
if ($conexion->connect_error) {
    // Si hay un error de conexión, se envía un mensaje de error JSON
    echo json_encode(['status' => 'error', 'message' => 'Error de conexión a la base de datos: ' . $conexion->connect_error]);
    exit; // Termina la ejecución del script
}

// 3. Preparar la consulta SQL para obtener todos los documentos
// Selecciona el id, nombre, palabras_clave y url_descarga de la tabla 'documentos'.
// Los ordena por nombre de forma ascendente.
$sql = "SELECT id, nombre, palabras_clave, url_descarga FROM documentos ORDER BY nombre ASC";

// Ejecutar la consulta
$resultado = $conexion->query($sql);

$documentos = []; // Inicializa un array vacío para almacenar los documentos

// 4. Procesar los resultados de la consulta
if ($resultado) {
    // Si la consulta fue exitosa, recorre cada fila de resultados
    while ($fila = $resultado->fetch_assoc()) {
        // Añade cada fila (documento) al array de documentos
        $documentos[] = $fila;
    }
    // Si se obtuvieron documentos, se envía un mensaje de éxito con el array de documentos
    echo json_encode(['status' => 'success', 'documentos' => $documentos]);
} else {
    // Si la consulta SQL falló, se envía un mensaje de error
    echo json_encode(['status' => 'error', 'message' => 'Error al obtener documentos: ' . $conexion->error]);
}

// 5. Cerrar la conexión a la base de datos
$conexion->close();
?>