<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../models/UserModel.php';

class AuthController
{
    public static function login(string $username, string $password): array
    {
        $username = trim($username);
        if ($username === '' || $password === '') {
            return ['ok' => false, 'message' => 'Usuario y contraseña son obligatorios.'];
        }

        $user = UserModel::findByUsername($username);
        if (!$user || (int)$user['estado'] !== 1) {
            return ['ok' => false, 'message' => 'Credenciales inválidas o usuario inactivo.'];
        }

        if (!password_verify($password, (string)$user['password'])) {
            return ['ok' => false, 'message' => 'Credenciales inválidas.'];
        }

        session_regenerate_safe();
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'nombre' => $user['nombre'],
            'apellido' => $user['apellido'],
            'usuario' => $user['usuario'],
            'rol' => $user['rol'],
            'foto' => $user['foto'] ?? null,
        ];

        return ['ok' => true, 'message' => 'Login correcto'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        session_destroy();
    }
}

