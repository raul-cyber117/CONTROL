<?php
require_once __DIR__ . '/Db.php';

class ClaseProfesorCursoModel
{
    public static function listAll(): array
    {
        $sql = "SELECT r.id,
                       c.id AS id_clase, c.grado, c.seccion, car.nombre AS carrera,
                       p.id AS id_profesor, u.nombre AS prof_nombre, u.apellido AS prof_apellido,
                       cu.id AS id_curso, cu.nombre AS curso_nombre
                 FROM clase_profesor_curso r
                 INNER JOIN clase c ON c.id = r.id_clase
                 LEFT JOIN carreras car ON car.id = c.id_carrera
                 INNER JOIN profesores p ON p.id = r.id_profesor
                 INNER JOIN usuarios u ON u.id = p.id_usuario
                 INNER JOIN cursos cu ON cu.id = r.id_curso
                 ORDER BY r.id DESC";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function create(int $idClase, int $idProfesor, int $idCurso): int
    {
        $sql = "INSERT INTO clase_profesor_curso (id_clase, id_profesor, id_curso) VALUES (?, ?, ?)";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('iii', $idClase, $idProfesor, $idCurso);
        $stmt->execute();
        return (int)db()->insert_id;
    }

    public static function delete(int $id): void
    {
        $sql = "DELETE FROM clase_profesor_curso WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }

    public static function clasesByProfesor(int $idProfesor): array
    {
        $sql = "SELECT DISTINCT c.id, c.grado, c.seccion, car.nombre AS carrera
                FROM clase_profesor_curso r
                INNER JOIN clase c ON c.id = r.id_clase
                LEFT JOIN carreras car ON car.id = c.id_carrera
                WHERE r.id_profesor = ?
                ORDER BY c.grado, c.seccion";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $idProfesor);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        return $rows ?: [];
    }

    public static function alumnosByClase(int $idClase): array
    {
        $sql = "SELECT a.id AS id_alumno, u.nombre, u.apellido, u.usuario
                FROM alumnos a
                INNER JOIN usuarios u ON u.id = a.id_usuario
                WHERE a.id_clase = ?
                ORDER BY u.apellido, u.nombre";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $idClase);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        return $rows ?: [];
    }
}
