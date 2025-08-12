<?php session_start(); ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Login Administrador</title>

  <link rel="stylesheet" href="../css/configuracion.css" />
  <style>
    /* Estilo para la alerta flotante */
    .alerta-flotante {
      position: fixed;
      top: 20px;
      right: 20px;
      background-color: #27ae60;
      color: white;
      padding: 15px 25px;
      border-radius: 8px;
      font-weight: bold;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
      z-index: 9999;
      opacity: 1;
      transition: opacity 0.5s ease;
      pointer-events: none;
    }
  </style>
</head>
<body class="dashboard-body">

<?php if (isset($_GET['registro']) && $_GET['registro'] === 'ok'): ?>
  <div id="alerta" class="alerta-flotante">
    ✅ Administrador creado con éxito.
  </div>

  <script>
    // Quitar el parámetro de la URL sin recargar la página
    if (window.history.replaceState) {
      const url = new URL(window.location);
      url.searchParams.delete('registro');
      window.history.replaceState({}, document.title, url.toString());
    }

    // Ocultar la alerta después de 2 segundos
    setTimeout(() => {
      const alerta = document.getElementById('alerta');
      alerta.style.opacity = '0';
      // Opcional: remover el elemento después de la transición
      setTimeout(() => alerta.remove(), 500);
    }, 2000);
  </script>
<?php endif; ?>

  <header class="dashboard-header">
    <h1>🔐 Acceso Administrador</h1>
  </header>

  <main class="dashboard-main">
    <section class="dashboard-card administradores">
      <form action="procesar_login.php" method="POST">
        <h2>Iniciar sesión</h2>
        <input type="text" name="usuario" placeholder="Usuario" required><br><br>
        <input type="password" name="contrasena" placeholder="Contraseña" required><br><br>
        <button type="submit">Ingresar</button>
      </form>
      <?php
        if (isset($_GET['error'])) {
            echo "<p style='color:red;'>Usuario o contraseña incorrectos</p>";
        }
      ?>

      <hr style="margin: 30px 0; border-color: #ccc;" />

      <!-- Botón para crear nuevo admin -->
      <div style="text-align: center;">
        <a href="clave_acceso.php" class="btn-crear-admin">➕ Crear nuevo administrador</a>
        <a href="../index.html" class="btn-volver">← Volver al Panel</a>
      </div>
    </section>
  </main>
</body>
</html>
