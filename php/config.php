<?php
// Configuración de base de datos
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "admin");
define("DB_NAME", "asistente");

// Límite de tokens gratuitos
define("TOKEN_LIMITE", 1000000);

// Clave de API Gemini
define("GEMINI_API_KEY", "AIzaSyAR13evvl7GnHaLt7xun7YjIzVmNw56mFY");

// URL de Gemini API
define("GEMINI_URL", "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=" . GEMINI_API_KEY);
