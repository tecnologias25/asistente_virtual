<?php
session_start();

// Verificar que el usuario ha iniciado sesión
if (!isset($_SESSION['admin_id'])) {
    header("Location: configuracion.php"); // Asegúrate de que esta ruta sea correcta para tu login
    exit;
}

// Conexión a la base de datos para obtener los documentos
$conexion = new mysqli("localhost", "root", "admin", "asistente");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error); // Muestra un error si la conexión falla
}

// Consulta para obtener todos los documentos
$sql_documentos = "SELECT id, nombre, palabras_clave, url_descarga FROM documentos ORDER BY id ASC";
$resultado_documentos = $conexion->query($sql_documentos);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../css/panel_2parte.css">
    <link rel="stylesheet" href="../css/panel_admin.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
    <header>
        <h1>🎛️ Panel de Administración</h1>
    </header>

    <main>
        <div class="panel-card">
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_usuario']); ?> 👋</h2>
            <p>Has iniciado sesión correctamente como administrador.</p>
            <a class="btn" href="panel_admin2.php">📚 Gestionar respuestas de vinculación</a>

            <a class="btn" href="logout.php">Cerrar sesión</a>
        </div>

        <div class="subir-documento-container">
            <form id="formSubirDocumento" action="../php/subir_documento.php" method="POST">
                <h3>Subir/Registrar documento</h3>
                <label for="nombre_doc">Nombre del Documento:</label>
                <input type="text" id="nombre_doc" name="nombre" placeholder="Ej: Manual de Usuario" required>

                <label for="palabras_clave_doc">Palabras Clave:</label>
                <input type="text" id="palabras_clave_doc" name="palabras_clave" placeholder="Ej: ficha, Juan, requisitos" required>

                <label for="url_drive_doc">URL de Descarga de Google Drive:</label>
                <input type="url" id="url_drive_doc" name="url_descarga" placeholder="Ej: https://drive.google.com/uc?export=download&id=ABCDEFGHIJKLMN" required>
                
                <button type="submit">Registrar Documento</button>
            </form>
            <div id="mensajeSubida" style="text-align: center; margin-top: 15px;"></div>
        </div>

        <div class="documentos-listado-container">
            <h3>Documentos Registrados</h3>
            <div class="contenedor-scroll"  id="listaDocumentos">
                <?php if ($resultado_documentos && $resultado_documentos->num_rows > 0): ?>
                    <table class="documentos-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Palabras Clave</th>
                                <th>URL Descarga</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($documento = $resultado_documentos->fetch_assoc()): ?>
                                <tr id="documento-<?php echo $documento['id']; ?>">
                                    <td><?php echo htmlspecialchars($documento['id']); ?></td>
                                    <td data-nombre="<?php echo htmlspecialchars($documento['nombre']); ?>"><?php echo htmlspecialchars($documento['nombre']); ?></td>
                                    <td data-palabras_clave="<?php echo htmlspecialchars($documento['palabras_clave']); ?>"><?php echo htmlspecialchars($documento['palabras_clave']); ?></td>
                                    <td class="url-cell" data-url_descarga="<?php echo htmlspecialchars($documento['url_descarga']); ?>">
                                        <a href="<?php echo htmlspecialchars($documento['url_descarga']); ?>" target="_blank">
                                            <?php echo htmlspecialchars($documento['url_descarga']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <button class="acciones-btn btn-editar" data-id="<?php echo $documento['id']; ?>">Editar</button>
                                        <button class="acciones-btn btn-eliminar" data-id="<?php echo $documento['id']; ?>">Eliminar</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="text-align: center; color: #555;">No hay documentos registrados aún.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h3>Editar Documento</h3>
            <div id="mensajeEdicion" style="text-align: center; margin-bottom: 15px;"></div>
            <form id="formEditarDocumento">
                <input type="hidden" id="edit_documento_id" name="id">
                
                <label for="edit_nombre">Nombre del Documento:</label>
                <input type="text" id="edit_nombre" name="nombre" required>

                <label for="edit_palabras_clave">Palabras Clave:</label>
                <input type="text" id="edit_palabras_clave" name="palabras_clave" required>

                <label for="edit_url_drive">URL de Descarga de Google Drive:</label>
                <input type="url" id="edit_url_drive" name="url_descarga" required>
                
                <button type="submit">Guardar Cambios</button>
            </form>
        </div>
    </div>

    <div id="deleteConfirmModal" class="modal modal-confirm">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h3>Confirmar Eliminación</h3>
            <p>¿Estás seguro de que quieres eliminar el documento "<strong id="documentoNombreEliminar"></strong>"?</p>
            <div class="button-group">
                <button id="confirmDeleteBtn" class="btn acciones-btn btn-confirmar">Sí, Eliminar</button>
                <button id="cancelDeleteBtn" class="btn acciones-btn btn-cancelar">Cancelar</button>
            </div>
        </div>
    </div>

    <script>
        // Función para cargar/recargar la tabla de documentos
        function cargarDocumentos() {
            fetch('obtener_documentos.php') // Necesitamos un nuevo script PHP que solo devuelva JSON
                .then(response => response.json())
                .then(data => {
                    const listaDocumentos = document.getElementById('listaDocumentos');
                    if (data.status === 'success') {
                        let tableHtml = `<table class="documentos-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Palabras Clave</th>
                                    <th>URL Descarga</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>`;
                        if (data.documentos.length > 0) {
                            data.documentos.forEach(doc => {
                                tableHtml += `<tr id="documento-${doc.id}">
                                    <td>${doc.id}</td>
                                    <td data-nombre="${doc.nombre}">${doc.nombre}</td>
                                    <td data-palabras_clave="${doc.palabras_clave}">${doc.palabras_clave}</td>
                                    <td class="url-cell" data-url_descarga="${doc.url_descarga}">
                                        <a href="${doc.url_descarga}" target="_blank">${doc.url_descarga}</a>
                                    </td>
                                    <td>
                                        <button class="acciones-btn btn-editar" data-id="${doc.id}">Editar</button>
                                        <button class="acciones-btn btn-eliminar" data-id="${doc.id}">Eliminar</button>
                                    </td>
                                </tr>`;
                            });
                        } else {
                            tableHtml += `<tr><td colspan="5" style="text-align: center; color: #555;">No hay documentos registrados aún.</td></tr>`;
                        }
                        tableHtml += `</tbody></table>`;
                        listaDocumentos.innerHTML = tableHtml;

                        // Volver a asignar eventos a los nuevos botones
                        asignarEventosBotones();

                    } else {
                        listaDocumentos.innerHTML = `<p style="text-align: center; color: red;">Error al cargar documentos: ${data.message}</p>`;
                    }
                })
                .catch(error => {
                    console.error('Error al cargar documentos:', error);
                    document.getElementById('listaDocumentos').innerHTML = `<p style="text-align: center; color: red;">Error de red al cargar documentos.</p>`;
                });
        }

        // --- Lógica para el Modal de Edición ---
        const editModal = document.getElementById('editModal');
        const closeEditButton = editModal.querySelector('.close-button');
        const formEditarDocumento = document.getElementById('formEditarDocumento');
        const mensajeEdicion = document.getElementById('mensajeEdicion');

        function openEditModal(id, nombre, palabras_clave, url_descarga) {
            document.getElementById('edit_documento_id').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_palabras_clave').value = palabras_clave;
            document.getElementById('edit_url_drive').value = url_descarga;
            mensajeEdicion.innerHTML = ''; // Limpiar mensajes anteriores
            editModal.style.display = 'block';
        }

        closeEditButton.onclick = function() {
            editModal.style.display = 'none';
        }

        formEditarDocumento.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(formEditarDocumento);
            const data = Object.fromEntries(formData.entries());

            fetch('../php/editar_documento.php', { // Usaremos el mismo editar_documento.php pero lo modificaremos para JSON
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    mensajeEdicion.innerHTML = `<p style='color: green;'>${result.message}</p>`;
                    // Actualizar la fila en la tabla sin recargar
                    const row = document.getElementById(`documento-${data.id}`);
                    if (row) {
                        row.querySelector('[data-nombre]').textContent = data.nombre;
                        row.querySelector('[data-nombre]').dataset.nombre = data.nombre; // Actualizar data-atributo
                        row.querySelector('[data-palabras_clave]').textContent = data.palabras_clave;
                        row.querySelector('[data-palabras_clave]').dataset.palabras_clave = data.palabras_clave;
                        const urlCell = row.querySelector('[data-url_descarga]');
                        urlCell.innerHTML = `<a href="${data.url_descarga}" target="_blank">${data.url_descarga}</a>`;
                        urlCell.dataset.url_descarga = data.url_descarga;
                    }
                    setTimeout(() => { editModal.style.display = 'none'; }, 1500); // Cerrar después de 1.5s
                } else {
                    mensajeEdicion.innerHTML = `<p style='color: red;'>${result.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Error al actualizar:', error);
                mensajeEdicion.innerHTML = `<p style='color: red;'>Error de red al intentar actualizar el documento.</p>`;
            });
        });

        // --- Lógica para el Modal de Confirmación de Eliminación ---
        const deleteConfirmModal = document.getElementById('deleteConfirmModal');
        const closeDeleteButton = deleteConfirmModal.querySelector('.close-button');
        const documentoNombreEliminar = document.getElementById('documentoNombreEliminar');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');
        let documentoIdToDelete = null;

        function openDeleteModal(id, nombre) {
            documentoIdToDelete = id;
            documentoNombreEliminar.textContent = nombre;
            deleteConfirmModal.style.display = 'block';
        }

        closeDeleteButton.onclick = function() {
            deleteConfirmModal.style.display = 'none';
        }

        cancelDeleteBtn.onclick = function() {
            deleteConfirmModal.style.display = 'none';
        }

        confirmDeleteBtn.onclick = function() {
            if (documentoIdToDelete) {
                fetch('eliminar_documento.php', { // Usaremos el mismo eliminar_documento.php pero lo modificaremos para JSON
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: documentoIdToDelete })
                })
                .then(response => response.json())
                .then(result => {
                    if (result.status === 'success') {
                        // Eliminar la fila de la tabla directamente
                        const row = document.getElementById(`documento-${documentoIdToDelete}`);
                        if (row) {
                            row.remove();
                        }
                        alert('Documento eliminado con éxito.'); // Alerta simple de éxito
                        deleteConfirmModal.style.display = 'none';
                        documentoIdToDelete = null; // Resetear el ID
                        // Recargar documentos para actualizar la tabla (en caso de que se quede vacía)
                        cargarDocumentos();
                    } else {
                        alert(`Error al eliminar: ${result.message}`); // Alerta de error
                    }
                })
                .catch(error => {
                    console.error('Error al eliminar:', error);
                    alert('Error de red al intentar eliminar el documento.');
                });
            }
        }

        // Cerrar modales al hacer clic fuera de ellos
        window.onclick = function(event) {
            if (event.target == editModal) {
                editModal.style.display = 'none';
            }
            if (event.target == deleteConfirmModal) {
                deleteConfirmModal.style.display = 'none';
            }
        }

        // Asignar eventos a los botones de editar y eliminar
        // Esta función se llamará inicialmente y después de cada carga de documentos
        function asignarEventosBotones() {
            document.querySelectorAll('.btn-editar').forEach(button => {
                button.onclick = function() {
                    const row = this.closest('tr');
                    const id = this.dataset.id;
                    const nombre = row.querySelector('[data-nombre]').dataset.nombre;
                    const palabras_clave = row.querySelector('[data-palabras_clave]').dataset.palabras_clave;
                    const url_descarga = row.querySelector('[data-url_descarga]').dataset.url_descarga;
                    openEditModal(id, nombre, palabras_clave, url_descarga);
                };
            });

            document.querySelectorAll('.btn-eliminar').forEach(button => {
                button.onclick = function() {
                    const row = this.closest('tr');
                    const id = this.dataset.id;
                    const nombre = row.querySelector('[data-nombre]').dataset.nombre;
                    openDeleteModal(id, nombre);
                };
            });
        }

        // Asignar eventos al cargar la página por primera vez
        document.addEventListener('DOMContentLoaded', asignarEventosBotones);

        // Lógica para el formulario de subir documento (AJAX)
        const formSubirDocumento = document.getElementById('formSubirDocumento');
        const mensajeSubida = document.getElementById('mensajeSubida');

        formSubirDocumento.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(formSubirDocumento);
            const data = Object.fromEntries(formData.entries());

            fetch(formSubirDocumento.action, { // La acción del formulario apunta a ../php/subir_documento.php
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    mensajeSubida.innerHTML = `<p style='color: green;'>${result.message}</p>`;
                    formSubirDocumento.reset(); // Limpiar el formulario
                    cargarDocumentos(); // Recargar la lista de documentos
                } else {
                    mensajeSubida.innerHTML = `<p style='color: red;'>${result.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Error al subir documento:', error);
                mensajeSubida.innerHTML = `<p style='color: red;'>Error de red al intentar subir el documento.</p>`;
            });
        });

    </script>
</body>
</html>

<?php
$conexion->close(); // Cerrar la conexión a la base de datos
?>