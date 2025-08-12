<?php
// asistente_virtual.php

// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "admin", "asistente");
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener el chat_id o redirigir para crear uno nuevo si no hay
$chat_id = $_GET['chat_id'] ?? null;
if (!$chat_id) {
    header("Location: nuevo_chat.php"); // ✅ CORRECCIÓN: Se eliminó la concatenación incorrecta de $chat_id
    exit;
}

// 🔁 AGREGADO: Obtener mensajes del chat actual
$mensajes_chat = [];
$stmt_mensajes = $conn->prepare("SELECT emisor, mensaje FROM mensajes_chat WHERE chat_id = ? ORDER BY fecha ASC");
$stmt_mensajes->bind_param("i", $chat_id);
$stmt_mensajes->execute();
$result_mensajes = $stmt_mensajes->get_result();
while ($fila = $result_mensajes->fetch_assoc()) {
    $mensajes_chat[] = $fila;
}
$stmt_mensajes->close();

// Obtener todos los chats guardados, ordenados por fecha
$sql = "SELECT id, titulo, fecha_creacion FROM chats_guardados ORDER BY fecha_creacion DESC";
$result = $conn->query($sql);

$hoy = new DateTime();
$hoy_str = $hoy->format('Y-m-d');
$grupos = [
    "Hoy" => [],
    "7 días anteriores" => [],
    "30 días anteriores" => [],
];
$meses = []; // Para agrupar chats por mes

while ($row = $result->fetch_assoc()) {
    $fecha_chat = new DateTime($row['fecha_creacion']);
    $fecha_str = $fecha_chat->format('Y-m-d');
    $diferencia = $hoy->diff($fecha_chat)->days;

    if ($fecha_str === $hoy_str) {
        $grupos["Hoy"][] = $row;
    } elseif ($diferencia <= 7) {
        $grupos["7 días anteriores"][] = $row;
    } elseif ($diferencia <= 30) {
        $grupos["30 días anteriores"][] = $row;
    } else {
        $mes = $fecha_chat->format('F');
        $meses[$mes][] = $row;
    }
}

// Procesar mensaje del usuario si la petición es POST...
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensajeUsuario = $_POST['mensaje'] ?? '';
    $stmt = $conn->prepare("SELECT * FROM documentos WHERE MATCH(nombre, palabras_clave) AGAINST (? IN NATURAL LANGUAGE MODE)");
    $stmt->bind_param("s", $mensajeUsuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $respuesta = "📄 He encontrado los siguientes documentos relacionados:\n\n";
        while ($doc = $resultado->fetch_assoc()) {
            $respuesta .= "📝 <strong>" . htmlspecialchars($doc['nombre']) . "</strong><br>";
            $respuesta .= "🔗 <a href='descargar_documento.php?archivo=" . urlencode($doc['archivo']) . "' target='_blank'>Descargar documento</a><br><br>";
        }
    } else {
        $respuesta = "🤖 Lo siento, no encontré documentos relacionados con tu solicitud.";
    }

    echo $respuesta;
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Asistente Virtual</title>

    <link rel="stylesheet" href="../css/asistente_virtual.css" />
    <link rel="stylesheet" href="../css/asistente_virtual_modern.css" />
    <link rel="stylesheet" href="../css/modal_edicion.css" />
    <link rel="stylesheet" href="../css/responsive.css"> <style>
        /* --- Estilos para menú opciones en chats guardados --- */
        .chat-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .chat-item span {
            flex-grow: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: pointer;
        }

        .chat-options {
            position: relative;
            flex-shrink: 0;
        }

        .options-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #bdc3c7;
            padding: 0 5px;
            user-select: none;
        }

        .options-btn:hover {
            color: #1abc9c;
        }

        .options-menu {
            display: none;
            position: absolute;
            top: 110%;
            right: 0;
            background-color: #34495e;
            border-radius: 4px;
            box-shadow: 0 0 6px rgba(0,0,0,0.3);
            z-index: 2000;
            min-width: 100px;
            padding: 5px 0;
        }

        .options-menu button {
            background: none;
            border: none;
            color: #ecf0f1;
            width: 100%;
            padding: 8px 12px;
            text-align: left;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .options-menu button:hover {
            background-color: #1abc9c;
            color: white;
        }
    </style>
</head>
<script>
    const chatId = <?= json_encode($chat_id) ?>;
</script>
<body>
    <header class="chat-header">
        <button class="toggle-sidebar-btn" onclick="toggleSidebar()">☰</button>
        <h1>Asistente Virtual</h1>
    </header>

    <div class="chat-container">
        <aside class="chat-sidebar open">
            <button class="sidebar-nav-btn" onclick="window.location.href='../index.html'">← Volver al Panel</button>
            <button class="sidebar-nav-btn" onclick="window.location.href='nuevo_chat.php'">+ Nuevo Chat</button>
            <div class="chat-historial">

                <?php foreach ($grupos as $grupo => $chats): ?>
                    <?php if (!empty($chats)): ?>
                        <h4><?= $grupo ?></h4>
                        <?php foreach ($chats as $chat): ?>
                            <div class="chat-item" data-chat-id="<?= $chat['id'] ?>">
                                <span title="<?= htmlspecialchars($chat['titulo']) ?>" onclick="abrirChat(<?= $chat['id'] ?>)">
                                    <?= htmlspecialchars($chat['titulo']) ?>
                                </span>

                                <div class="chat-options">
                                    <button class="options-btn" aria-label="Opciones">⋯</button>
                                    <div class="options-menu">
                                        <button onclick="renombrarChat(<?= $chat['id'] ?>)">Renombrar</button>
                                        <button onclick="eliminarChat(<?= $chat['id'] ?>)">Eliminar</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php foreach ($meses as $mes => $chats): ?>
                    <h4><?= $mes ?></h4>
                    <?php foreach ($chats as $chat): ?>
                        <div class="chat-item" data-chat-id="<?= $chat['id'] ?>">
                            <span title="<?= htmlspecialchars($chat['titulo']) ?>" onclick="abrirChat(<?= $chat['id'] ?>)">
                                <?= htmlspecialchars($chat['titulo']) ?>
                            </span>
                            <div class="chat-options">
                                <button class="options-btn" aria-label="Opciones">⋯</button>
                                <div class="options-menu">
                                    <button onclick="renombrarChat(<?= $chat['id'] ?>)">Renombrar</button>
                                    <button onclick="eliminarChat(<?= $chat['id'] ?>)">Eliminar</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </aside>

        
        <div class="main-overlay" aria-hidden="true"></div>


        <main class="chat-main">
            <div class="background-logo"></div> 
            <div id="chat-messages" class="chat-box">

                <?php if (!empty($mensajes_chat)): ?>
                    <?php foreach ($mensajes_chat as $msg): ?>
                        <div class="chat <?= $msg['emisor'] === 'usuario' ? 'user' : 'response' ?>">
                            <img src="../img/<?= $msg['emisor'] === 'usuario' ? 'user' : 'chatbot' ?>.jpg" class="chat-avatar" />
                            <span title="<?= htmlspecialchars($msg['mensaje']) ?>"><?= nl2br(htmlspecialchars($msg['mensaje'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="chat response">
                        <img src="../img/chatbot.jpg" class="chat-avatar" />
                        <span title="¡Hola! ¿Cómo puedo ayudarte hoy?">¡Hola!<br />¿Cómo puedo ayudarte hoy?</span>
                    </div>
                <?php endif; ?>
            </div>

            <form id="chat-form">
                <input type="text" id="user-input" placeholder="Escribe tu mensaje..." autocomplete="off" required />
                <button type="submit">Enviar</button>
            </form>
        </main>
    </div>

    <div id="modal-editar-chat" class="modal">
        <div class="modal-contenido">
            <h2>Editar nombre del chat</h2>
            <input type="text" id="nuevo-nombre-chat" placeholder="Nuevo título" />
            <input type="hidden" id="chat-id-editando" />
            <div class="modal-botones">
                <button onclick="guardarNuevoNombre()">Guardar</button>
                <button onclick="cerrarModal()">Cancelar</button>
            </div>
        </div>
    </div>

    <div id="notification" class="notification hidden"></div>

    <script src="../js/asistente_virtual.js"></script>
    <script>
        // JS para toggle del menú opciones
        document.querySelectorAll('.options-btn').forEach(btn => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                // Cerrar otros menús abiertos
                document.querySelectorAll('.options-menu').forEach(menu => {
                    if (menu !== btn.nextElementSibling) menu.style.display = 'none';
                });
                // Alternar menú actual
                const menu = btn.nextElementSibling;
                menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
            });
        });

        // Cerrar menú si se hace clic fuera
        document.addEventListener('click', () => {
            document.querySelectorAll('.options-menu').forEach(menu => {
                menu.style.display = 'none';
            });
        });
    </script>
</body>
</html>