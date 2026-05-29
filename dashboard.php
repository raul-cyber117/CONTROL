<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/helpers.php';
require_auth();

$user = current_user();
$rol = $user['rol'] ?? '';

if ($rol === ROLE_ADMIN) {
    require __DIR__ . '/pages/admin/dashboard.php';
    exit;
}
if ($rol === ROLE_PROFESOR) {
    require __DIR__ . '/pages/profesor/dashboard.php';
    exit;
}
if ($rol === ROLE_ALUMNO) {
    require __DIR__ . '/pages/alumno/dashboard.php';
    exit;
}

http_response_code(403);
echo "Rol no válido.";
