<?php
require_once __DIR__ . '/Db.php';
require_once __DIR__ . '/Validation.php';

class CarreraModel
{
    public static function listAll(bool $onlyActive = false): array
    {
        $where = $onlyActive ? "WHERE estado = 1" : "";
        $sql = "SELECT id, nombre, descripcion, estado
                FROM carreras
                $where
                ORDER BY nombre";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function create(array $data): int
    {
        $nombre = Validation::lettersOnly((string)($data['nombre'] ?? ''), 'Nombre', 60);
        $descripcion = trim($data['descripcion'] ?? '');
        $descripcion = $descripcion === '' ? null : $descripcion;
        $estado = (int)($data['estado'] ?? 1);
        $estado = $estado === 1 ? 1 : 0;

        $sql = "INSERT INTO carreras (nombre, descripcion, estado) VALUES (?, ?, ?)";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssi', $nombre, $descripcion, $estado);
        $stmt->execute();
        return (int)db()->insert_id;
    }

    public static function update(int $id, array $data): void
    {
        $nombre = Validation::lettersOnly((string)($data['nombre'] ?? ''), 'Nombre', 60);
        $descripcion = trim($data['descripcion'] ?? '');
        $descripcion = $descripcion === '' ? null : $descripcion;
        $estado = (int)($data['estado'] ?? 1);
        $estado = $estado === 1 ? 1 : 0;

        $sql = "UPDATE carreras SET nombre=?, descripcion=?, estado=? WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssii', $nombre, $descripcion, $estado, $id);
        $stmt->execute();
    }

    public static function delete(int $id): void
    {
        $sql = "DELETE FROM carreras WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}
