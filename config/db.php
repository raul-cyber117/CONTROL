<?php
/**
 * Conexión MySQL (MySQLi)
 * Basado en el código proporcionado por el cliente.
 *
 * IMPORTANTE:
 * - No se hace echo ni close aquí, porque este archivo se incluye en todo el sistema.
 * - Si quieres probar la conexión manualmente, crea un script que incluya este archivo y haga un var_dump.
 */

$Servidor = "localhost";
$Usuario = "root";
$password = "";
$BaseDeDatos = "bd_usuarios";

// crear conexion
$conn = null;
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($Servidor, $Usuario, $password, $BaseDeDatos);

// verificar conexion
if ($conn->connect_error) {
    die("Conexion fallida: " . $conn->connect_error);
}

// charset recomendado
$conn->set_charset('utf8mb4');
