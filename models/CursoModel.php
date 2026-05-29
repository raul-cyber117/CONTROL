<?php
require_once __DIR__ . '/Db.php';

class CursoModel
{
    public static function listAll(): array
    {
        $sql = "SELECT id, nombre, descripcion FROM cursos ORDER BY nombre";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function create(array $data): int
    {
        $nombre = trim($data['nombre'] ?? '');
        $descripcion = trim($data['descripcion'] ?? '');
        $descripcion = $descripcion === '' ? null : $descripcion;

        $sql = "INSERT INTO cursos (nombre, descripcion) VALUES (?, ?)";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ss', $nombre, $descripcion);
        $stmt->execute();
        return (int)db()->insert_id;
    }

    public static function update(int $id, array $data): void
    {
        $nombre = trim($data['nombre'] ?? '');
        $descripcion = trim($data['descripcion'] ?? '');
        $descripcion = $descripcion === '' ? null : $descripcion;

        $sql = "UPDATE cursos SET nombre=?, descripcion=? WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssi', $nombre, $descripcion, $id);
        $stmt->execute();
    }

    public static function delete(int $id): void
    {
        $sql = "DELETE FROM cursos WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}

