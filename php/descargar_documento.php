<?php
// descargar_documento.php

// Ruta base donde se encuentran almacenados tus documentos.
// ¡MUY IMPORTANTE!: Ajusta esta ruta a la ubicación real de tu carpeta "documentos".
// Ejemplo: si tus scripts PHP están en 'mi_proyecto/php/' y tus documentos en 'mi_proyecto/documentos/',
// entonces la ruta relativa sería '../documentos/'.
$ruta_base_documentos = "../documentos/"; 

if (isset($_GET['archivo'])) {
    $nombre_archivo_codificado = $_GET['archivo'];
    $nombre_archivo = urldecode($nombre_archivo_codificado); // Decodifica el nombre del archivo

    // Ruta completa al archivo en el servidor.
    // Usamos basename() por seguridad para prevenir ataques de "path traversal".
    // Esto asegura que el archivo solicitado esté dentro de la ruta base.
    $ruta_completa_archivo = $ruta_base_documentos . basename($nombre_archivo);

    // Verificaciones de seguridad:
    // 1. Comprueba si el archivo existe.
    // 2. Comprueba si es realmente un archivo (no un directorio).
    if (file_exists($ruta_completa_archivo) && is_file($ruta_completa_archivo)) {
        
        // Determinar el tipo MIME del archivo para que el navegador sepa cómo manejarlo.
        // Requiere la extensión 'fileinfo' de PHP, que suele estar habilitada por defecto.
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $ruta_completa_archivo);
        finfo_close($finfo);

        // Si no se puede determinar el tipo MIME, usa un tipo genérico que fuerza la descarga.
        if ($mime_type === false) {
            $mime_type = 'application/octet-stream'; 
        }

        // Establecer las cabeceras HTTP necesarias para forzar la descarga del archivo.
        header("Content-Type: " . $mime_type);
        header("Content-Disposition: attachment; filename=\"" . basename($nombre_archivo) . "\"");
        header("Content-Length: " . filesize($ruta_completa_archivo));
        header("Content-Transfer-Encoding: binary");
        header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
        header("Pragma: public");
        header("Expires: 0");

        // Limpiar el búfer de salida para evitar que se envíe contenido HTML/texto antes del archivo.
        ob_clean();
        flush();

        // Leer el archivo y enviarlo directamente al navegador.
        readfile($ruta_completa_archivo);
        exit; // Termina la ejecución del script después de enviar el archivo.
    } else {
        // Respuesta en caso de que el archivo no sea encontrado o sea inválido.
        http_response_code(404);
        echo "Error 404: El archivo solicitado no fue encontrado o no es válido.";
        exit;
    }
} else {
    // Respuesta en caso de que no se proporcione el parámetro 'archivo' en la URL.
    http_response_code(400);
    echo "Error 400: No se especificó ningún archivo para descargar.";
    exit;
}
?>