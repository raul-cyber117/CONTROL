<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']) && isset($_SESSION['user']['id']);
}

function current_user(): ?array
{
    return is_logged_in() ? $_SESSION['user'] : null;
}

function require_auth(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

/**
 * @param string[] $rolesPermitidos
 */
function require_roles(array $rolesPermitidos): void
{
    require_auth();
    $user = current_user();
    $rol = $user['rol'] ?? '';
    if (!in_array($rol, $rolesPermitidos, true)) {
        http_response_code(403);
        echo "Acceso denegado.";
        exit;
    }
}
