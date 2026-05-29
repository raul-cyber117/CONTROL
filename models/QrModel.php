<?php
require_once __DIR__ . '/Db.php';
require_once __DIR__ . '/AlumnoModel.php';

class QrModel
{
    public static function listAll(): array
    {
        $sql = "SELECT a.id AS id_alumno, u.nombre, u.apellido, u.usuario,
                       c.grado, c.seccion, car.nombre AS carrera,
                       q.codigo, q.estado, q.fecha_creacion
                 FROM alumnos a
                 INNER JOIN usuarios u ON u.id = a.id_usuario
                 INNER JOIN clase c ON c.id = a.id_clase
                 LEFT JOIN carreras car ON car.id = c.id_carrera
                 LEFT JOIN codigo_qr q ON q.id_alumno = a.id
                 ORDER BY a.id DESC";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function findByAlumnoId(int $idAlumno): ?array
    {
        $sql = "SELECT id, id_alumno, codigo, fecha_creacion, estado
                FROM codigo_qr
                WHERE id_alumno = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $idAlumno);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }

    public static function ensureForAlumno(int $idAlumno): string
    {
        $existing = self::findByAlumnoId($idAlumno);
        if ($existing && (int)$existing['estado'] === 1) {
            return (string)$existing['codigo'];
        }

        $codigo = AlumnoModel::buildQrCode($idAlumno);
        if ($existing) {
            $sqlU = "UPDATE codigo_qr SET codigo=?, fecha_creacion=NOW(), estado=1 WHERE id_alumno=?";
            $stmtU = db()->prepare($sqlU);
            $stmtU->bind_param('si', $codigo, $idAlumno);
            $stmtU->execute();
        } else {
            $sqlI = "INSERT INTO codigo_qr (id_alumno, codigo, estado) VALUES (?, ?, 1)";
            $stmtI = db()->prepare($sqlI);
            $stmtI->bind_param('is', $idAlumno, $codigo);
            $stmtI->execute();
        }

        return $codigo;
    }

    public static function regenerate(int $idAlumno): string
    {
        $existing = self::findByAlumnoId($idAlumno);
        $codigo = AlumnoModel::buildQrCode($idAlumno);
        if ($existing) {
            $sql = "UPDATE codigo_qr SET codigo=?, fecha_creacion=NOW(), estado=1 WHERE id_alumno=?";
            $stmt = db()->prepare($sql);
            $stmt->bind_param('si', $codigo, $idAlumno);
            $stmt->execute();
            return $codigo;
        }

        $sqlI = "INSERT INTO codigo_qr (id_alumno, codigo, estado) VALUES (?, ?, 1)";
        $stmtI = db()->prepare($sqlI);
        $stmtI->bind_param('is', $idAlumno, $codigo);
        $stmtI->execute();
        return $codigo;
    }

    public static function findAlumnoByCode(string $code): ?array
    {
        $sql = "SELECT q.id_alumno, q.estado
                FROM codigo_qr q
                WHERE q.codigo = ?
                LIMIT 1";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('s', $code);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        return $row ?: null;
    }
}
