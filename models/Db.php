<?php
require_once __DIR__ . '/../config/db.php';

/**
 * Retorna la conexión MySQLi global ($conn) creada en config/db.php
 */
function db(): mysqli
{
    global $conn;
    return $conn;
}

