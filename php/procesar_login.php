<?php
session_start();

// Configuración de la base de datos (ajusta según tu entorno)
$host = "localhost";
$db = "asistente";
$user = "root";
$pass = "admin";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contrasena'];

    if ($usuario && $contrasena) {
        // Conectar a la base de datos
        $mysqli = new mysqli($host, $user, $pass, $db);
        if ($mysqli->connect_errno) {
            die("Error de conexión: " . $mysqli->connect_error);
        }

        // Buscar usuario
        $stmt = $mysqli->prepare("SELECT id, contrasena FROM administradores WHERE usuario = ?");
        $stmt->bind_param("s", $usuario);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $hash);
            $stmt->fetch();

            if (password_verify($contrasena, $hash)) {
                // Login exitoso
                $_SESSION['admin_id'] = $id;
                $_SESSION['admin_usuario'] = $usuario;

                // Aquí si quieres, puedes dar acceso para crear admin (ejemplo)
                $_SESSION['acceso_crear_admin'] = true;

                // Redirigir al panel de administración
                header("Location: panel_admin.php");
                exit;
            } else {
                // Contraseña incorrecta
                header("Location: configuracion.php?error=1");
                exit;
            }
        } else {
            // Usuario no existe
            header("Location: configuracion.php?error=1");
            exit;
        }

        $stmt->close();
        $mysqli->close();
    } else {
        // Falta usuario o contraseña
        header("Location: configuracion.php?error=1");
        exit;
    }
} else {
    // Método no permitido
    header("Location: configuracion.php");
    exit;
}
