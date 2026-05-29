<?php
declare(strict_types=1);

// Utilidad local para limpiar OPcache cuando el servidor está sirviendo código viejo.
// Seguridad: solo permite acceso desde localhost.

$ip = $_SERVER['REMOTE_ADDR'] ?? '';
$allowed = ['127.0.0.1', '::1'];
if (!in_array($ip, $allowed, true)) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Forbidden\n";
    exit;
}

header('Content-Type: text/plain; charset=utf-8');

if (!function_exists('opcache_reset')) {
    echo "OPcache no está habilitado.\n";
    exit;
}

$ok = opcache_reset();
echo $ok ? "OPcache limpiado.\n" : "No se pudo limpiar OPcache (o reinicio pendiente).\n";

