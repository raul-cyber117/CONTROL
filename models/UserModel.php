<?php
require_once __DIR__ . '/Db.php';
require_once __DIR__ . '/Validation.php';

class UserModel
{
    public static function findByUsername(string $username): ?array
    {
        $sql = "SELECT id, nombre, apellido, usuario, password, rol, estado, foto, fecha_creacion
                FROM usuarios
                WHERE usuario = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public static function findById(int $id): ?array
    {
        $sql = "SELECT id, nombre, apellido, usuario, rol, estado, foto, fecha_creacion
                FROM usuarios
                WHERE id = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public static function listAll(): array
    {
        $sql = "SELECT id, nombre, apellido, usuario, rol, estado, foto, fecha_creacion
                FROM usuarios
                ORDER BY id DESC";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function countByRole(string $role): int
    {
        $sql = "SELECT COUNT(*) AS total FROM usuarios WHERE rol = ? AND estado = 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('s', $role);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return (int)($row['total'] ?? 0);
    }

    public static function create(array $data): int
    {
        $nombre = Validation::lettersOnly((string)($data['nombre'] ?? ''), 'Nombre', 30);
        $apellido = Validation::lettersOnly((string)($data['apellido'] ?? ''), 'Apellido', 30);
        $usuario = Validation::maxLengthRequired((string)($data['usuario'] ?? ''), 'Usuario', 15);
        $password = Validation::maxLengthRequired((string)($data['password'] ?? ''), 'Contraseña', 15);
        $rol = (string)($data['rol'] ?? '');
        $estado = (int)($data['estado'] ?? 1);

        $hash = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO usuarios (nombre, apellido, usuario, password, rol, estado)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('sssssi', $nombre, $apellido, $usuario, $hash, $rol, $estado);
        $stmt->execute();
        return (int)db()->insert_id;
    }

    public static function update(int $id, array $data): void
    {
        $nombre = Validation::lettersOnly((string)($data['nombre'] ?? ''), 'Nombre', 30);
        $apellido = Validation::lettersOnly((string)($data['apellido'] ?? ''), 'Apellido', 30);
        $usuario = Validation::maxLengthRequired((string)($data['usuario'] ?? ''), 'Usuario', 15);
        $rol = (string)($data['rol'] ?? '');
        $estado = (int)($data['estado'] ?? 1);
        $password = trim((string)($data['password'] ?? ''));

        if ($password !== '') {
            $password = Validation::maxLength($password, 'Contraseña', 15);
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $sql = "UPDATE usuarios SET nombre=?, apellido=?, usuario=?, password=?, rol=?, estado=? WHERE id=?";
            $stmt = db()->prepare($sql);
            $stmt->bind_param('sssssii', $nombre, $apellido, $usuario, $hash, $rol, $estado, $id);
            $stmt->execute();
            return;
        }

        $sql = "UPDATE usuarios SET nombre=?, apellido=?, usuario=?, rol=?, estado=? WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssssii', $nombre, $apellido, $usuario, $rol, $estado, $id);
        $stmt->execute();
    }

    public static function setPhoto(int $id, ?string $filename): void
    {
        $sql = "UPDATE usuarios SET foto=? WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('si', $filename, $id);
        $stmt->execute();
    }

    public static function deactivate(int $id): void
    {
        $sql = "UPDATE usuarios SET estado=0 WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public static function delete(int $id): void
    {
        $sql = "DELETE FROM usuarios WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}
