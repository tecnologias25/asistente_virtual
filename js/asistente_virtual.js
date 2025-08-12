// ✅ Limpia saltos de línea repetidos para evitar <br /><br /><br /> no deseados
function cleanBreaks(html) {
    return html
        .replace(/(<br\s*\/?>\s*){2,}/gi, "<br>")
        .replace(/^\s*<br\s*\/?>/gi, "")
        .replace(/(<br\s*\/?>\s*)+$/gi, "");
}

// ================================================================
// ✅ SIDEBAR: Abrir y cerrar el panel lateral y el OVERLAY
// ================================================================
function toggleSidebar() {
    const sidebar = document.querySelector(".chat-sidebar");
    const overlay = document.querySelector(".main-overlay");
    
    // Alterna la clase 'open' en el sidebar y 'show' en el overlay
    sidebar.classList.toggle("open");
    overlay.classList.toggle("show");
}

// ✅ Abrir un chat existente
function abrirChat(id) {
    window.location.href = `asistente_virtual.php?chat_id=${id}`;
}

// ✅ Renombrar un chat guardado (versión prompt)
function renombrarChatPrompt(id) {
    const nuevoNombre = prompt("Nuevo nombre del chat:");
    if (nuevoNombre) {
        fetch("renombrar_chat.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id=${id}&titulo=${encodeURIComponent(nuevoNombre)}`
        })
        .then(() => {
            showNotification("Chat renombrado con éxito", "success");
            location.reload();
        })
        .catch(() => showNotification("Error al renombrar el chat", "error"));
    }
}

// ✅ Eliminar un chat guardado
function eliminarChat(id) {
    if (confirm("¿Estás seguro de eliminar este chat?")) {
        fetch("eliminar_chat.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `id=${id}`
        })
        .then(() => {
            showNotification("Chat eliminado", "success");
            location.reload();
        })
        .catch(() => showNotification("Error al eliminar el chat", "error"));
    }
}

// ✅ Simular escritura de texto del asistente
function typeTextWithHtml(element, text, speed = 15, callback) {
    const parts = text.split("<br><br>📂 También se encontraron estos documentos:<br><br>");
    const geminiText = parts[0];
    const documentHtml = parts[1] ? "<br><br>📂 También se encontraron estos documentos:<br><br>" + parts[1] : "";

    let index = 0;
    let buffer = "";
    element.innerHTML = '';

    function type() {
        if (index < geminiText.length) {
            buffer += geminiText.charAt(index);
            element.innerHTML = buffer;
            index++;
            setTimeout(type, speed);
        } else {
            if (documentHtml) {
                element.innerHTML += cleanBreaks(documentHtml);
            }
            if (callback) {
                callback();
            }
        }
    }
    type();
}

// ✅ Enviar formulario y mostrar respuesta del asistente
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("chat-form");
    const userInput = document.getElementById("user-input");
    const chatMessages = document.getElementById("chat-messages");
    const sidebarToggleBtn = document.querySelector(".toggle-sidebar-btn");
    const overlay = document.querySelector(".main-overlay");

    // ✅ Nuevo: Escucha el clic en el botón de la barra lateral
    sidebarToggleBtn.addEventListener("click", toggleSidebar);

    // ✅ Nuevo: Escucha el clic en el overlay para cerrar el menú
    overlay.addEventListener("click", toggleSidebar);


    form.addEventListener("submit", async function (e) {
        e.preventDefault();
        const userText = userInput.value.trim();
        if (!userText) return;

        const userMsg = document.createElement("div");
        userMsg.className = "chat user";
        userMsg.innerHTML = `
            <img src="../img/user.jpg" class="chat-avatar" />
            <span>${userText}</span>
        `;
        chatMessages.appendChild(userMsg);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        userInput.value = "";
        userInput.disabled = true;

        const botMsg = document.createElement("div");
        botMsg.className = "chat response";
        const typingSpan = document.createElement("span");
        typingSpan.className = "mensaje-respuesta";
        typingSpan.innerHTML = "Escribiendo...";
        botMsg.innerHTML = `<img src="../img/chatbot.jpg" class="chat-avatar" />`;
        botMsg.appendChild(typingSpan);
        chatMessages.appendChild(botMsg);
        chatMessages.scrollTop = chatMessages.scrollHeight;

        try {
            const chatId = new URLSearchParams(window.location.search).get("chat_id");

            const response = await fetch("procesar_mensaje.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    mensaje: userText,
                    chat_id: chatId
                })
            });

            const data = await response.json();

            // ✅ Verificar si la respuesta es válida o fue bloqueada por contenido sensible
            if (!data.respuesta || data.respuesta.includes("Lo siento, no tengo una respuesta en este momento.")) {
                typingSpan.innerHTML = "⚠️ Tu mensaje no pudo ser procesado. Podría contener nombres reales, lugares específicos o datos sensibles.";
                showNotification("Consulta no válida por contenido privado o sensible.", "warning");
                userInput.disabled = false;
                userInput.focus();
                return;
            }

            // ✅ Mostrar respuesta con animación
            typeTextWithHtml(typingSpan, data.respuesta, 15, () => {
                userInput.disabled = false;
                userInput.focus();
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });

            // ✅ ACTUALIZAR TÍTULO EN TIEMPO REAL SIN RECARGAR CON data-chat-id
            if (data.nuevo_titulo) {
                const chatItem = document.querySelector(`.chat-item[data-chat-id="${chatId}"] span`);
                if (chatItem) {
                    chatItem.textContent = data.nuevo_titulo;
                }
            }

        } catch (error) {
            console.error("Error en la petición:", error);
            typingSpan.innerHTML = "Error al obtener respuesta del asistente.";
            showNotification("Hubo un error al procesar tu mensaje.", "error");
            userInput.disabled = false;
            userInput.focus();
        }
    });
});

// ✅ Función de notificación moderna
function showNotification(message, type = "info") {
    const notif = document.createElement("div");
    notif.className = `custom-notification ${type}`;
    notif.textContent = message;
    document.body.appendChild(notif);

    setTimeout(() => notif.classList.add("visible"), 100);
    setTimeout(() => {
        notif.classList.remove("visible");
        setTimeout(() => notif.remove(), 300);
    }, 3000);
}

// ✅ Notificación clásica centrada (mantengo por si la usas en otro lado)
function mostrarNotificacion(mensaje) {
    const noti = document.getElementById('notification');
    noti.textContent = mensaje;
    noti.classList.remove('hidden');
    noti.classList.add('show');

    setTimeout(() => {
        noti.classList.remove('show');
        noti.classList.add('hidden');
    }, 3000);
}

// ✅ Renombrar chat con modal
function renombrarChat(id) {
    document.getElementById('modal-editar-chat').style.display = 'flex';
    document.getElementById('chat-id-editando').value = id;
    document.getElementById('nuevo-nombre-chat').value = '';
}

function cerrarModal() {
    document.getElementById('modal-editar-chat').style.display = 'none';
}

function guardarNuevoNombre() {
    const nuevoNombre = document.getElementById('nuevo-nombre-chat').value.trim();
    const id = document.getElementById('chat-id-editando').value;

    if (nuevoNombre === '') {
        alert("Por favor escribe un nuevo nombre");
        return;
    }

    fetch('renombrar_chat.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}&titulo=${encodeURIComponent(nuevoNombre)}`
    })
    .then(response => response.text())
    .then(() => {
        cerrarModal();
        location.reload();
    })
    .catch(error => console.error('Error:', error));
}