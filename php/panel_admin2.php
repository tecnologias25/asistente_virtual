<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: configuracion.php");
    exit;
}

require_once("../php/conexion.php");

// --- Insertar ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nueva_palabra']) && isset($_POST['nueva_respuesta'])) {
    $palabra = $conn->real_escape_string($_POST['nueva_palabra']);
    $respuesta = $conn->real_escape_string($_POST['nueva_respuesta']);
    $stmt = $conn->prepare("INSERT INTO respuestas_vinculacion (palabra_clave, respuesta) VALUES (?, ?)");
    $stmt->bind_param("ss", $palabra, $respuesta);
    $stmt->execute();
    $stmt->close();
    header("Location: panel_admin2.php");
    exit;
}

// --- Actualizar ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['editar_id']) && isset($_POST['editar_palabra']) && isset($_POST['editar_respuesta'])) {
    $id = intval($_POST['editar_id']);
    $palabra = $conn->real_escape_string($_POST['editar_palabra']);
    $respuesta = $conn->real_escape_string($_POST['editar_respuesta']);
    $stmt = $conn->prepare("UPDATE respuestas_vinculacion SET palabra_clave = ?, respuesta = ? WHERE id = ?");
    $stmt->bind_param("ssi", $palabra, $respuesta, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: panel_admin2.php");
    exit;
}

// --- Eliminar vía GET (fallback) ---
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $stmt = $conn->prepare("DELETE FROM respuestas_vinculacion WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: panel_admin2.php");
    exit;
}

// --- Obtener datos ---
$respuestas_query = $conn->query("SELECT * FROM respuestas_vinculacion ORDER BY palabra_clave ASC");
$respuestas = [];
if ($respuestas_query) {
    while ($fila = $respuestas_query->fetch_assoc()) {
        $respuestas[] = $fila;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Respuestas del Asistente Virtual</title>
    <link rel="stylesheet" href="../css/panel_admin2.css">
    <style>
        .acciones .botones-acciones {
            display: flex;
            gap: 12px;
        }
        .data-table td {
            text-align: justify;
            vertical-align: top;
        }
        .respuesta-celda {
            max-width: 400px;
            word-wrap: break-word;
        }
        .ver-mas-link {
            color: #007bff;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
        }
        .ver-mas-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <h1>🤖 Gestión de Respuestas - Vinculación</h1>
    </header>

    <main>
        <a class="btn-back" href="panel_admin.php">🔙 Volver al Panel Principal</a>

        <section class="panel-card form-section">
            <h2>Agregar Nueva Respuesta</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="nueva_palabra">Palabra Clave:</label>
                    <input type="text" id="nueva_palabra" name="nueva_palabra" required>
                </div>
                <div class="form-group">
                    <label for="nueva_respuesta">Respuesta:</label>
                    <textarea id="nueva_respuesta" name="nueva_respuesta" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn-submit">Agregar Respuesta</button>
            </form>
        </section>

        <section class="panel-card table-section">
            <h2>Respuestas Registradas</h2>
            <?php if (!empty($respuestas)): ?>
                <div class="contenedor-scroll" id="listaRespuestas">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Palabra Clave</th>
                                <th>Respuesta</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($respuestas as $fila): ?>
                                <tr>
                                    <td><?= $fila['id'] ?></td>
                                    <td><?= htmlspecialchars($fila['palabra_clave']) ?></td>
                                    <td class="respuesta-celda">
                                        <?php
                                            $respuesta_completa = htmlspecialchars($fila['respuesta']);
                                            $respuesta_corta = substr($respuesta_completa, 0, 200);
                                            $tiene_ver_mas = strlen($respuesta_completa) > 200;
                                        ?>
                                        <span class="respuesta-corta"><?= nl2br($respuesta_corta) ?><?= $tiene_ver_mas ? '...' : '' ?></span>
                                        <span class="respuesta-completa" style="display: none;"><?= nl2br($respuesta_completa) ?></span>
                                        <?php if ($tiene_ver_mas): ?>
                                            <br>
                                            <a href="javascript:void(0);" class="ver-mas-link">Ver más</a>
                                        <?php endif; ?>
                                    </td>
                                    <td class="acciones">
                                        <div class="botones-acciones">
                                            <button class="btn-edit"
                                                    data-id="<?= $fila['id'] ?>"
                                                    data-palabra="<?= htmlspecialchars($fila['palabra_clave']) ?>"
                                                    data-respuesta="<?= htmlspecialchars($fila['respuesta']) ?>">
                                                ✏️ Editar
                                            </button>
                                            <button class="btn-delete-trigger" data-id="<?= $fila['id'] ?>">❌ Eliminar</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="no-data-message">No hay respuestas registradas aún.</p>
            <?php endif; ?>
        </section>
    </main>

    <!-- Modal de Edición -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>Editar Respuesta</h2>
            <form method="POST" action="">
                <input type="hidden" id="edit-id" name="editar_id">
                <div class="form-group">
                    <label for="edit-palabra">Palabra Clave:</label>
                    <input type="text" id="edit-palabra" name="editar_palabra" required>
                </div>
                <div class="form-group">
                    <label for="edit-respuesta">Respuesta:</label>
                    <textarea id="edit-respuesta" name="editar_respuesta" rows="4" required></textarea>
                </div>
                <button type="submit" class="btn-submit">Guardar Cambios</button>
            </form>
        </div>
    </div>

    <!-- Modal de Confirmación de Eliminación -->
    <div id="deleteConfirmModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>Confirmar Eliminación</h2>
            <p>¿Estás seguro de que quieres eliminar esta respuesta? Esta acción no se puede deshacer.</p>
            <form method="GET" action="">
                <input type="hidden" id="delete-id" name="eliminar">
                <div class="modal-actions">
                    <button type="button" class="btn-cancel">Cancelar</button>
                    <button type="submit" class="btn-delete">Eliminar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const respuestasData = <?= json_encode($respuestas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;

        // Editar
        const editModal = document.getElementById('editModal');
        const closeEditModalButton = editModal.querySelector('.close-button');
        const editButtons = document.querySelectorAll('.btn-edit');
        const editIdInput = document.getElementById('edit-id');
        const editPalabraInput = document.getElementById('edit-palabra');
        const editRespuestaInput = document.getElementById('edit-respuesta');

        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                const id = this.dataset.id;
                const respuesta = respuestasData.find(item => item.id == id);
                if (respuesta) {
                    editIdInput.value = respuesta.id;
                    editPalabraInput.value = respuesta.palabra_clave;
                    editRespuestaInput.value = respuesta.respuesta
                        .replace(/\\r\\n|\\n|\\r/g, "\n")
                        .replace(/\r\n|\n|\r/g, "\n")
                        .replace(/\n{2,}/g, "\n\n");

                    editModal.style.display = 'block';
                }
            });
        });

        closeEditModalButton.addEventListener('click', () => editModal.style.display = 'none');
        window.addEventListener('click', event => {
            if (event.target == editModal) editModal.style.display = 'none';
        });

        // Eliminar
        const deleteConfirmModal = document.getElementById('deleteConfirmModal');
        const closeDeleteModalButton = deleteConfirmModal.querySelector('.close-button');
        const deleteTriggerButtons = document.querySelectorAll('.btn-delete-trigger');
        const deleteIdInput = document.getElementById('delete-id');
        const cancelDeleteButton = deleteConfirmModal.querySelector('.btn-cancel');

        deleteTriggerButtons.forEach(button => {
            button.addEventListener('click', function() {
                deleteIdInput.value = this.dataset.id;
                deleteConfirmModal.style.display = 'block';
            });
        });

        closeDeleteModalButton.addEventListener('click', () => deleteConfirmModal.style.display = 'none');
        cancelDeleteButton.addEventListener('click', () => deleteConfirmModal.style.display = 'none');
        window.addEventListener('click', event => {
            if (event.target == deleteConfirmModal) deleteConfirmModal.style.display = 'none';
        });

        // Ver más / Ver menos
        document.querySelectorAll('.ver-mas-link').forEach(link => {
            link.addEventListener('click', function () {
                const celda = this.closest('.respuesta-celda');
                const corta = celda.querySelector('.respuesta-corta');
                const completa = celda.querySelector('.respuesta-completa');

                if (completa.style.display === 'none') {
                    completa.style.display = 'inline';
                    corta.style.display = 'none';
                    this.textContent = 'Ver menos';
                } else {
                    completa.style.display = 'none';
                    corta.style.display = 'inline';
                    this.textContent = 'Ver más';
                }
            });
        });
    </script>
</body>
</html>

<?php $conn->close(); ?>
