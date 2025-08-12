<?php
session_start();

// Verificar que se haya pasado la validación de clave
if (!isset($_SESSION['acceso_crear_admin']) || $_SESSION['acceso_crear_admin'] !== true) {
    header("Location: clave_acceso.php");
    exit;
}

// Datos de conexión MySQL
$host = "localhost";
$db = "asistente";
$user = "root";
$pass = "admin";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = trim($_POST['usuario']);
    $contrasena = $_POST['contrasena'];

    if ($usuario && $contrasena) {
        $mysqli = new mysqli($host, $user, $pass, $db);

        if ($mysqli->connect_errno) {
            $mensaje = "Error al conectar a la base de datos: " . $mysqli->connect_error;
        } else {
            $stmt = $mysqli->prepare("SELECT id FROM administradores WHERE usuario = ?");
            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $mensaje = "El usuario ya existe.";
            } else {
                $hash = password_hash($contrasena, PASSWORD_DEFAULT);
                $stmt = $mysqli->prepare("INSERT INTO administradores (usuario, contrasena) VALUES (?, ?)");
                $stmt->bind_param("ss", $usuario, $hash);
                if ($stmt->execute()) {
                    // Limpiar acceso y redirigir
                    unset($_SESSION['acceso_crear_admin']);
                    header("Location: configuracion.php?registro=ok");
                    exit;
                } else {
                    $mensaje = "Error al crear administrador.";
                }
            }

            $stmt->close();
            $mysqli->close();
        }
    } else {
        $mensaje = "Por favor completa todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Crear Nuevo Administrador</title>
    <link rel="stylesheet" href="../css/configuracion.css" />
</head>
<body class="dashboard-body">
    <header class="dashboard-header">
        <h1>➕ Crear Nuevo Administrador</h1>
    </header>

    <main class="dashboard-main">
        <section class="dashboard-card administradores">
            <form method="POST" action="">
                <h2>Nuevo Administrador</h2>
                <input type="text" name="usuario" placeholder="Usuario" required>
                <input type="password" name="contrasena" placeholder="Contraseña" required>
                <button type="submit">Crear Admin</button>
                <?php if ($mensaje): ?>
                    <p><?php echo htmlspecialchars($mensaje); ?></p>
                <?php endif; ?>
            </form>
        </section>
    </main>
</body>
</html>
