<?php
require_once __DIR__ . '/Db.php';
require_once __DIR__ . '/Validation.php';

class ProfesorModel
{
    public static function listAll(): array
    {
        $sql = "SELECT p.id AS id_profesor, u.id AS id_usuario, u.nombre, u.apellido, u.usuario, u.estado,
                       p.especialidad
                FROM profesores p
                INNER JOIN usuarios u ON u.id = p.id_usuario
                ORDER BY p.id DESC";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function findByUserId(int $userId): ?array
    {
        $sql = "SELECT p.id AS id_profesor
                FROM profesores p
                WHERE p.id_usuario = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public static function findById(int $idProfesor): ?array
    {
        $sql = "SELECT p.id AS id_profesor, p.id_usuario, p.especialidad
                FROM profesores p
                WHERE p.id = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $idProfesor);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public static function createWithUser(array $userData, ?string $especialidad): int
    {
        db()->begin_transaction();
        try {
            $nombre = Validation::lettersOnly((string)($userData['nombre'] ?? ''), 'Nombre', 30);
            $apellido = Validation::lettersOnly((string)($userData['apellido'] ?? ''), 'Apellido', 30);
            $usuario = Validation::maxLengthRequired((string)($userData['usuario'] ?? ''), 'Usuario', 15);
            $password = Validation::maxLengthRequired((string)($userData['password'] ?? ''), 'Contraseña', 15);
            $estado = (int)($userData['estado'] ?? 1);

            $hash = password_hash($password, PASSWORD_BCRYPT);
            $rol = 'profesor';

            $sqlU = "INSERT INTO usuarios (nombre, apellido, usuario, password, rol, estado) VALUES (?, ?, ?, ?, ?, ?)";
            $stmtU = db()->prepare($sqlU);
            $stmtU->bind_param('sssssi', $nombre, $apellido, $usuario, $hash, $rol, $estado);
            $stmtU->execute();
            $idUsuario = (int)db()->insert_id;

            $esp = Validation::lettersOnlyNullable($especialidad, 'Especialidad', 60);
            $sqlP = "INSERT INTO profesores (id_usuario, especialidad) VALUES (?, ?)";
            $stmtP = db()->prepare($sqlP);
            $stmtP->bind_param('is', $idUsuario, $esp);
            $stmtP->execute();
            $idProfesor = (int)db()->insert_id;

            db()->commit();
            return $idProfesor;
        } catch (Throwable $e) {
            db()->rollback();
            throw $e;
        }
    }

    public static function updateProfesor(int $idProfesor, array $userData, ?string $especialidad): void
    {
        $p = self::findById($idProfesor);
        if (!$p) {
            throw new RuntimeException('Profesor no encontrado.');
        }
        $idUsuario = (int)$p['id_usuario'];

        db()->begin_transaction();
        try {
            $nombre = Validation::lettersOnly((string)($userData['nombre'] ?? ''), 'Nombre', 30);
            $apellido = Validation::lettersOnly((string)($userData['apellido'] ?? ''), 'Apellido', 30);
            $usuario = Validation::maxLengthRequired((string)($userData['usuario'] ?? ''), 'Usuario', 15);
            $estado = (int)($userData['estado'] ?? 1);
            $password = trim((string)($userData['password'] ?? ''));

            if ($password !== '') {
                $password = Validation::maxLength($password, 'Contraseña', 15);
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $sqlU = "UPDATE usuarios SET nombre=?, apellido=?, usuario=?, password=?, estado=? WHERE id=? AND rol='profesor'";
                $stmtU = db()->prepare($sqlU);
                $stmtU->bind_param('ssssii', $nombre, $apellido, $usuario, $hash, $estado, $idUsuario);
                $stmtU->execute();
            } else {
                $sqlU = "UPDATE usuarios SET nombre=?, apellido=?, usuario=?, estado=? WHERE id=? AND rol='profesor'";
                $stmtU = db()->prepare($sqlU);
                $stmtU->bind_param('sssii', $nombre, $apellido, $usuario, $estado, $idUsuario);
                $stmtU->execute();
            }

            $esp = Validation::lettersOnlyNullable($especialidad, 'Especialidad', 60);
            $sqlP = "UPDATE profesores SET especialidad=? WHERE id=?";
            $stmtP = db()->prepare($sqlP);
            $stmtP->bind_param('si', $esp, $idProfesor);
            $stmtP->execute();

            db()->commit();
        } catch (Throwable $e) {
            db()->rollback();
            throw $e;
        }
    }
}
