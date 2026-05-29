<?php
// Configuración y arranque de sesión

if (function_exists('ini_set')) {
    @ini_set('opcache.validate_timestamps', '1');
    @ini_set('opcache.revalidate_freq', '0');
}

if (session_status() === PHP_SESSION_NONE) {
    // Cookies de sesión más seguras
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.cookie_samesite', 'Lax');
    // En local normalmente no hay HTTPS. Cambia a 1 en producción con HTTPS.
    ini_set('session.cookie_secure', '0');

    session_start();
}

// Regenerar ID de sesión después de login (anti-fixation)
function session_regenerate_safe(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}
