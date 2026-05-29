<?php
require_once __DIR__ . '/Db.php';

class ClaseModel
{
    public static function listAll(): array
    {
        $sql = "SELECT c.id, c.grado, c.seccion, c.id_carrera, ca.nombre AS carrera
                FROM clase c
                LEFT JOIN carreras ca ON ca.id = c.id_carrera
                ORDER BY c.grado, c.seccion";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function create(array $data): int
    {
        $grado = trim($data['grado'] ?? '');
        $seccion = trim($data['seccion'] ?? '');
        $idCarrera = (int)($data['id_carrera'] ?? 0);

        $sql = "INSERT INTO clase (grado, seccion, id_carrera) VALUES (?, ?, NULLIF(?, 0))";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssi', $grado, $seccion, $idCarrera);
        $stmt->execute();
        return (int)db()->insert_id;
    }

    public static function update(int $id, array $data): void
    {
        $grado = trim($data['grado'] ?? '');
        $seccion = trim($data['seccion'] ?? '');
        $idCarrera = (int)($data['id_carrera'] ?? 0);

        $sql = "UPDATE clase SET grado=?, seccion=?, id_carrera=NULLIF(?, 0) WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssii', $grado, $seccion, $idCarrera, $id);
        $stmt->execute();
    }

    public static function delete(int $id): void
    {
        $sql = "DELETE FROM clase WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}
