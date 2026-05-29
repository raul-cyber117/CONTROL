<?php
require_once __DIR__ . '/Db.php';
require_once __DIR__ . '/Validation.php';

class AlumnoModel
{
    public static function listAll(): array
    {
        $sql = "SELECT a.id AS id_alumno, u.id AS id_usuario, u.nombre, u.apellido, u.usuario, u.estado,
                       c.id AS id_clase, c.grado, c.seccion, ca.nombre AS carrera
                FROM alumnos a
                INNER JOIN usuarios u ON u.id = a.id_usuario
                INNER JOIN clase c ON c.id = a.id_clase
                LEFT JOIN carreras ca ON ca.id = c.id_carrera
                ORDER BY a.id DESC";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function findByUserId(int $userId): ?array
    {
        $sql = "SELECT a.id AS id_alumno, a.id_clase
                FROM alumnos a
                WHERE a.id_usuario = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public static function findById(int $idAlumno): ?array
    {
        $sql = "SELECT a.id AS id_alumno, a.id_usuario, a.id_clase
                FROM alumnos a
                WHERE a.id = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $idAlumno);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public static function createWithUser(array $userData, int $idClase): int
    {
        db()->begin_transaction();
        try {
            $nombre = Validation::lettersOnly((string)($userData['nombre'] ?? ''), 'Nombre', 30);
            $apellido = Validation::lettersOnly((string)($userData['apellido'] ?? ''), 'Apellido', 30);
            $usuario = Validation::maxLengthRequired((string)($userData['usuario'] ?? ''), 'Usuario', 15);
            $password = Validation::maxLengthRequired((string)($userData['password'] ?? ''), 'Contraseña', 15);
            $estado = (int)($userData['estado'] ?? 1);

            $hash = password_hash($password, PASSWORD_BCRYPT);
            $rol = 'alumno';

            $sqlU = "INSERT INTO usuarios (nombre, apellido, usuario, password, rol, estado) VALUES (?, ?, ?, ?, ?, ?)";
            $stmtU = db()->prepare($sqlU);
            $stmtU->bind_param('sssssi', $nombre, $apellido, $usuario, $hash, $rol, $estado);
            $stmtU->execute();
            $idUsuario = (int)db()->insert_id;

            $sqlA = "INSERT INTO alumnos (id_usuario, id_clase) VALUES (?, ?)";
            $stmtA = db()->prepare($sqlA);
            $stmtA->bind_param('ii', $idUsuario, $idClase);
            $stmtA->execute();
            $idAlumno = (int)db()->insert_id;

            // Crear QR inicial
            $codigo = self::buildQrCode($idAlumno);
            $sqlQ = "INSERT INTO codigo_qr (id_alumno, codigo, estado) VALUES (?, ?, 1)";
            $stmtQ = db()->prepare($sqlQ);
            $stmtQ->bind_param('is', $idAlumno, $codigo);
            $stmtQ->execute();

            db()->commit();
            return $idAlumno;
        } catch (Throwable $e) {
            db()->rollback();
            throw $e;
        }
    }

    public static function buildQrCode(int $idAlumno): string
    {
        // Formato simple: ALU|<id>|<token>
        $token = bin2hex(random_bytes(16));
        return "ALU|{$idAlumno}|{$token}";
    }

    public static function updateAlumno(int $idAlumno, array $userData, int $idClase): void
    {
        $al = self::findById($idAlumno);
        if (!$al) {
            throw new RuntimeException('Alumno no encontrado.');
        }
        $idUsuario = (int)$al['id_usuario'];

        db()->begin_transaction();
        try {
            // Actualizar usuario (mantener rol alumno)
            $nombre = Validation::lettersOnly((string)($userData['nombre'] ?? ''), 'Nombre', 30);
            $apellido = Validation::lettersOnly((string)($userData['apellido'] ?? ''), 'Apellido', 30);
            $usuario = Validation::maxLengthRequired((string)($userData['usuario'] ?? ''), 'Usuario', 15);
            $estado = (int)($userData['estado'] ?? 1);
            $password = trim((string)($userData['password'] ?? ''));

            if ($password !== '') {
                $password = Validation::maxLength($password, 'Contraseña', 15);
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $sqlU = "UPDATE usuarios SET nombre=?, apellido=?, usuario=?, password=?, estado=? WHERE id=? AND rol='alumno'";
                $stmtU = db()->prepare($sqlU);
                $stmtU->bind_param('ssssii', $nombre, $apellido, $usuario, $hash, $estado, $idUsuario);
                $stmtU->execute();
            } else {
                $sqlU = "UPDATE usuarios SET nombre=?, apellido=?, usuario=?, estado=? WHERE id=? AND rol='alumno'";
                $stmtU = db()->prepare($sqlU);
                $stmtU->bind_param('sssii', $nombre, $apellido, $usuario, $estado, $idUsuario);
                $stmtU->execute();
            }

            $sqlA = "UPDATE alumnos SET id_clase=? WHERE id=?";
            $stmtA = db()->prepare($sqlA);
            $stmtA->bind_param('ii', $idClase, $idAlumno);
            $stmtA->execute();

            db()->commit();
        } catch (Throwable $e) {
            db()->rollback();
            throw $e;
        }
    }
}
