<?php
header("Content-Type: application/json");

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "admin", "asistente");
if ($conexion->connect_error) {
    echo json_encode(["respuesta" => "❌ Error de conexión con la base de datos."]);
    exit;
}

session_start();
if (!isset($_SESSION["tokens_usados"])) {
    $_SESSION["tokens_usados"] = 0;
}

// Leer entrada JSON
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, true);

$mensaje_usuario = trim($input["mensaje"] ?? "");
$chat_id = $input["chat_id"] ?? null;

if ($mensaje_usuario === "") {
    echo json_encode(["respuesta" => "No se recibió ningún mensaje."]);
    exit;
}

$limite_tokens = 1000000;

// --- Crear nuevo chat si no hay chat_id ---
$titulo_generado = null;
if (!$chat_id) {
    // Insertar nuevo chat con título temporal
    $stmt_nuevo_chat = $conexion->prepare("INSERT INTO chats_guardados (titulo, fecha_creacion) VALUES ('Nuevo Chat', NOW())");
    $stmt_nuevo_chat->execute();
    $chat_id = $stmt_nuevo_chat->insert_id;
    $stmt_nuevo_chat->close();

    // Generar título para nuevo chat con Gemini API
    $apiKey = "AIzaSyAR13evvl7GnHaLt7xun7YjIzVmNw56mFY";  // Cambia por tu API Key
    $urlTitulo = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=$apiKey";
    $promptTitulo = "Resume en una frase breve el siguiente mensaje:\n" . $mensaje_usuario;

    $dataTitulo = [
        "contents" => [
            [
                "parts" => [
                    ["text" => $promptTitulo]
                ]
            ]
        ]
    ];

    $chTitulo = curl_init();
    curl_setopt_array($chTitulo, [
        CURLOPT_URL => $urlTitulo,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
        CURLOPT_POSTFIELDS => json_encode($dataTitulo)
    ]);

    $responseTitulo = curl_exec($chTitulo);
    curl_close($chTitulo);

    $titulo_generado = "Consulta inicial"; // default
    if ($responseTitulo !== false) {
        $resultadoTitulo = json_decode($responseTitulo, true);
        if (isset($resultadoTitulo["candidates"][0]["content"]["parts"][0]["text"])) {
            $titulo_generado = trim($resultadoTitulo["candidates"][0]["content"]["parts"][0]["text"]);
            $titulo_generado = preg_replace("/[\r\n]+/", " ", $titulo_generado);
            $titulo_generado = strtok($titulo_generado, "\n");
            if (strlen($titulo_generado) > 100) {
                $titulo_generado = substr($titulo_generado, 0, 100) . "...";
            }
        }
    }

    // Actualizar el título generado en BD
    $stmt_actualizar = $conexion->prepare("UPDATE chats_guardados SET titulo = ? WHERE id = ?");
    $stmt_actualizar->bind_param("si", $titulo_generado, $chat_id);
    $stmt_actualizar->execute();
    $stmt_actualizar->close();
} else {
    // Si chat ya existe, obtener el título actual
    $stmt_titulo = $conexion->prepare("SELECT titulo FROM chats_guardados WHERE id = ?");
    $stmt_titulo->bind_param("i", $chat_id);
    $stmt_titulo->execute();
    $stmt_titulo->bind_result($titulo_actual);
    $titulo_obtenido = $stmt_titulo->fetch();
    $stmt_titulo->close();

    $titulo_generado = $titulo_actual;

    // Si el título está en "Nuevo Chat" o vacío, generar nuevo título Gemini
    if ($titulo_obtenido && (trim($titulo_actual) === "Nuevo Chat" || trim($titulo_actual) === "")) {
        $apiKey = "AIzaSyAR13evvl7GnHaLt7xun7YjIzVmNw56mFY";
        $urlTitulo = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=$apiKey";
        $promptTitulo = "Resume en una frase breve el siguiente mensaje:\n" . $mensaje_usuario;

        $dataTitulo = [
            "contents" => [
                [
                    "parts" => [
                        ["text" => $promptTitulo]
                    ]
                ]
            ]
        ];

        $chTitulo = curl_init();
        curl_setopt_array($chTitulo, [
            CURLOPT_URL => $urlTitulo,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
            CURLOPT_POSTFIELDS => json_encode($dataTitulo)
        ]);

        $responseTitulo = curl_exec($chTitulo);
        curl_close($chTitulo);

        if ($responseTitulo !== false) {
            $resultadoTitulo = json_decode($responseTitulo, true);
            if (isset($resultadoTitulo["candidates"][0]["content"]["parts"][0]["text"])) {
                $nuevoTitulo = trim($resultadoTitulo["candidates"][0]["content"]["parts"][0]["text"]);
                $nuevoTitulo = preg_replace("/[\r\n]+/", " ", $nuevoTitulo);
                $nuevoTitulo = strtok($nuevoTitulo, "\n");
                if (strlen($nuevoTitulo) > 100) {
                    $nuevoTitulo = substr($nuevoTitulo, 0, 100) . "...";
                }
                $titulo_generado = $nuevoTitulo;

                // Actualizar título en BD
                $stmt_actualizar = $conexion->prepare("UPDATE chats_guardados SET titulo = ? WHERE id = ?");
                $stmt_actualizar->bind_param("si", $titulo_generado, $chat_id);
                $stmt_actualizar->execute();
                $stmt_actualizar->close();
            }
        }
    }
}

// --- Control tokens usados ---
$tokens_estimados = ceil(strlen($mensaje_usuario) / 4);
$_SESSION["tokens_usados"] += $tokens_estimados;

if ($_SESSION["tokens_usados"] > $limite_tokens) {
    echo json_encode([
        "respuesta" => "⚠️ Límite de uso gratuito de Gemini API alcanzado.",
        "tokens_usados" => $_SESSION["tokens_usados"],
        "advertencia" => "⚠️ Has superado el límite gratuito de tokens.",
        "chat_id" => $chat_id,
        "nuevo_titulo" => $titulo_generado
    ]);
    exit;
}

// --- Guardar mensaje del usuario ---
$stmt_insert_user = $conexion->prepare("INSERT INTO mensajes_chat (chat_id, emisor, mensaje) VALUES (?, 'usuario', ?)");
$stmt_insert_user->bind_param("is", $chat_id, $mensaje_usuario);
$stmt_insert_user->execute();
$stmt_insert_user->close();

// --- Buscar respuesta predefinida en respuestas_vinculacion (insensible a mayúsculas) ---
$consulta_respuesta = $conexion->prepare("
    SELECT respuesta FROM respuestas_vinculacion
    WHERE LOWER(?) LIKE CONCAT('%', LOWER(palabra_clave), '%')
    ORDER BY LENGTH(palabra_clave) DESC
    LIMIT 1
");
$consulta_respuesta->bind_param("s", $mensaje_usuario);
$consulta_respuesta->execute();
$consulta_respuesta->bind_result($respuesta_directa);

if ($consulta_respuesta->fetch()) {
    $consulta_respuesta->close();

    // Normalizar saltos de línea
    $respuesta_directa = str_replace(["\\r\\n", "\\n", "\\r"], "\n", $respuesta_directa);
    $respuesta_directa = str_replace(["\r\n", "\r"], "\n", $respuesta_directa);
    $respuesta_directa = preg_replace("/\n{2,}/", "\n\n", $respuesta_directa);
    $respuesta_directa = trim($respuesta_directa);

    // Guardar respuesta asistente en BD
    $stmt_insert_bot = $conexion->prepare("INSERT INTO mensajes_chat (chat_id, emisor, mensaje) VALUES (?, 'asistente', ?)");
    $stmt_insert_bot->bind_param("is", $chat_id, $respuesta_directa);
    $stmt_insert_bot->execute();
    $stmt_insert_bot->close();

    echo json_encode([
        "respuesta" => nl2br($respuesta_directa),
        "tokens_usados" => $_SESSION["tokens_usados"],
        "advertencia" => "",
        "chat_id" => $chat_id,
        "nuevo_titulo" => $titulo_generado,
        "debug_info" => [
            "fuente" => "respuesta_vinculacion (base de datos local)",
            "palabra_detectada" => $mensaje_usuario
        ]
    ]);
    exit;
}
$consulta_respuesta->close();

// --- Buscar documentos relacionados ---
$condiciones = [];
foreach (preg_split('/\s+/', $mensaje_usuario) as $palabra) {
    $palabra = $conexion->real_escape_string($palabra);
    if ($palabra !== "") {
        $condiciones[] = "(nombre LIKE '%$palabra%' OR palabras_clave LIKE '%$palabra%')";
    }
}
$where = $condiciones ? implode(" OR ", $condiciones) : "1=0";

$sql = "SELECT nombre, url_descarga FROM documentos WHERE $where LIMIT 5";
$resultado = $conexion->query($sql);

$documentos_html = "";
$documentos_contexto = "";
if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $nombre = htmlspecialchars($fila["nombre"]);
        $url = $fila["url_descarga"];
        if (preg_match('/(?:id=|\/d\/)([a-zA-Z0-9_-]{10,})/', $url, $match)) {
            $drive_id = $match[1];
            $link = "https://drive.google.com/uc?export=download&id=$drive_id";
            $documentos_html .= "<p>📄 <a href='$link' target='_blank'><strong>Descargar $nombre</strong></a></p>";
            $documentos_contexto .= "- Documento: $nombre\n";
        }
    }
}

// --- Construcción del contexto para Gemini API ---
$instruccion_fija = "IMPORTANTE: Solo puedes responder usando información oficial de la carrera de Tecnologías de la Información de la UNESUM. El usuario preguntó: $mensaje_usuario.";

$contexto = $instruccion_fija . "\n\nEl usuario preguntó: " . $mensaje_usuario . "\n\n";

if (!empty($documentos_contexto)) {
    $contexto .= "Documentos relacionados encontrados:\n" . $documentos_contexto;
} else {
    $contexto .= "No se encontraron documentos. Responde a la consulta.";
}

// --- Petición a Gemini API ---
$apiKey = "AIzaSyAR13evvl7GnHaLt7xun7YjIzVmNw56mFY";  // Igual API key
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=$apiKey";

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $contexto]
            ]
        ]
    ]
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

$respuesta_final = "Lo siento, no tengo una respuesta en este momento.";

if ($response !== false) {
    $resultado = json_decode($response, true);

    // Manejar error explícito de API
    if (isset($resultado["error"])) {
        echo json_encode([
            "respuesta" => "⚠️ Tu mensaje no pudo ser procesado porque contiene nombres reales, lugares específicos o información sensible.",
            "tokens_usados" => $_SESSION["tokens_usados"],
            "advertencia" => "⚠️ Consulta rechazada por las políticas de seguridad de la API de Gemini.",
            "chat_id" => $chat_id,
            "nuevo_titulo" => $titulo_generado,
            "debug_info" => [
                "error_api" => $resultado["error"],
                "contexto_enviado_a_gemini" => $contexto
            ]
        ]);
        exit;
    }

    if (isset($resultado["candidates"][0]["content"]["parts"][0]["text"])) {
        $respuesta_final = $resultado["candidates"][0]["content"]["parts"][0]["text"];
    }
}

// --- Guardar respuesta asistente ---
$stmt_insert_bot = $conexion->prepare("INSERT INTO mensajes_chat (chat_id, emisor, mensaje) VALUES (?, 'asistente', ?)");
$stmt_insert_bot->bind_param("is", $chat_id, $respuesta_final);
$stmt_insert_bot->execute();
$stmt_insert_bot->close();

// --- Formatear respuesta para HTML ---
$respuesta_completa = nl2br($respuesta_final);
if (!empty($documentos_html)) {
    $respuesta_completa .= "<br><br>📂 También se encontraron estos documentos:<br><br>$documentos_html";
}

// --- Advertencia tokens cerca del límite ---
$advertencia = "";
if ($_SESSION["tokens_usados"] > $limite_tokens * 0.8) {
    $advertencia = "⚠️ Estás cerca del límite de tokens gratuitos.";
}

// --- Respuesta JSON final ---
echo json_encode([
    "respuesta" => $respuesta_completa,
    "tokens_usados" => $_SESSION["tokens_usados"],
    "advertencia" => $advertencia,
    "chat_id" => $chat_id,
    "nuevo_titulo" => $titulo_generado,
    "debug_info" => [
        "raw_api_response" => $response ?? null,
        "decoded_api_response" => $resultado ?? [],
        "curl_error" => $error ?? '',
        "contexto_enviado_a_gemini" => $contexto
    ]
]);
