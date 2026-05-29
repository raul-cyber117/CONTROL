<?php
// Configuración general del sistema
// Nota: Ajusta BASE_URL si instalas el proyecto en una subcarpeta diferente.

define('APP_NAME', 'CONTROL - Asistencias QR');
define('APP_ENV', 'local'); // local | prod

// Ruta base (auto-detect)
$__docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$__projectRoot = realpath(__DIR__ . '/..');
$__baseUrl = '/';

if ($__docRoot && $__projectRoot) {
    $__docRootNorm = str_replace('\\', '/', $__docRoot);
    $__projNorm = str_replace('\\', '/', $__projectRoot);
    if (str_starts_with($__projNorm, $__docRootNorm)) {
        $__rel = substr($__projNorm, strlen($__docRootNorm));
        $__baseUrl = $__rel === '' ? '/' : $__rel;
    }
}

$__baseUrl = rtrim($__baseUrl, '/') . '/';
define('BASE_URL', $__baseUrl);

// Roles permitidos
define('ROLE_ADMIN', 'admin');
define('ROLE_PROFESOR', 'profesor');
define('ROLE_ALUMNO', 'alumno');

// Carpeta de subida (fotos de perfil)
define('UPLOADS_DIR', __DIR__ . '/../uploads');
define('PROFILE_UPLOAD_DIR', UPLOADS_DIR . '/profiles');
define('PROFILE_UPLOAD_URL', BASE_URL . 'uploads/profiles/');

// Zona horaria (ajusta si es necesario)
date_default_timezone_set('America/Guatemala');
