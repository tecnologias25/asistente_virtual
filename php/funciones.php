<?php
require_once "config.php";

// Conexión a base de datos
function conectarBD() {
    $conexion = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conexion->connect_error) {
        return null;
    }
    return $conexion;
}

// Estimar tokens
function estimarTokens($mensaje) {
    return ceil(strlen($mensaje) / 4);
}

// Verificar si ya excedió el límite de tokens
function excedeLimiteTokens($tokens_actuales) {
    return $tokens_actuales > TOKEN_LIMITE;
}

// Detectar intención de búsqueda de documentos
function hayIntencionBusqueda($mensaje) {
    $keywords = ['documento', 'archivo', 'ejemplo', 'formato', 'plantilla', 'descargar', 'obtener', 'necesito', 'buscar', 'ver', 'dame', 'tienes'];
    foreach ($keywords as $palabra) {
        if (stripos($mensaje, $palabra) !== false) return true;
    }
    return false;
}

// Construir el contexto para Gemini
function construirContextoGemini($mensaje, $documentos_texto, $hubo_intencion) {
    if (!empty($documentos_texto)) {
        return "INSTRUCCIÓN PARA EL ASISTENTE: Si la pregunta del usuario está relacionada con los documentos encontrados a continuación, tu respuesta DEBE empezar con una frase como 'Aquí tienes el archivo de ejemplo de...' o 'Para ayudarte, encontré el documento...'. NO crees enlaces ni menciones URLs.\n\nDocumentos relevantes encontrados:\n$documentos_texto\nPregunta del usuario:\n$mensaje";
    }

    if ($hubo_intencion) {
        return "El usuario ha preguntado: $mensaje. Se intentó buscar documentos relacionados pero no se encontraron resultados válidos.";
    }

    return "El usuario ha preguntado: $mensaje. Responde a la pregunta del usuario de manera útil.";
}

// Llamar a Gemini API
function obtenerRespuestaGemini($contexto) {
    $data = [
        "contents" => [[
            "parts" => [["text" => $contexto]]
        ]]
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, GEMINI_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [$response, $error, $http_code];
}
