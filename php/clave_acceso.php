<?php
session_start();
require '../php/conexion.php'; // Asegúrate que esta ruta es correcta según tu estructura

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $clave_ingresada = trim($_POST['clave']);

    // Consulta la primera clave registrada en la tabla
    $sql = "SELECT clave FROM claves_acceso LIMIT 1";
    $resultado = $conn->query($sql);

    if ($resultado && $resultado->num_rows > 0) {
        $row = $resultado->fetch_assoc();
        $clave_correcta = $row['clave'];

        if ($clave_ingresada === $clave_correcta) {
            $_SESSION['acceso_crear_admin'] = true;
            header("Location: crear_admin.php");
            exit;
        } else {
            $error = "Clave incorrecta. Intenta nuevamente.";
        }
    } else {
        $error = "No se encontró ninguna clave de acceso registrada.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Acceso Crear Administrador</title>
    <link rel="stylesheet" href="../css/configuracion.css" />
</head>
<body class="dashboard-body">
    <header class="dashboard-header">
        <h1>🔑 Ingreso de Clave de Acceso</h1>
    </header>

    <main class="dashboard-main">
        <section class="dashboard-card administradores">
            <form method="POST" action="">
                <h2>Introduce la clave para crear un nuevo administrador</h2>
                <input type="password" name="clave" placeholder="Clave de acceso" required>
                <button type="submit">Validar clave</button>
                <?php if ($error): ?>
                    <p><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
            </form>
        </section>
    </main>
</body>
</html>
