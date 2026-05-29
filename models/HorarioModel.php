<?php
require_once __DIR__ . '/Db.php';

class HorarioModel
{
    public static function listAll(): array
    {
        $sql = "SELECT h.id, h.hora_entrada, h.hora_salida, h.dia, c.grado, c.seccion, car.nombre AS carrera, c.id AS id_clase
                FROM horario h
                INNER JOIN clase c ON c.id = h.id_clase
                LEFT JOIN carreras car ON car.id = c.id_carrera
                ORDER BY FIELD(h.dia,'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'), h.hora_entrada";
        $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        return $res ?: [];
    }

    public static function listByClase(int $idClase): array
    {
        $sql = "SELECT id, hora_entrada, hora_salida, dia
                FROM horario
                WHERE id_clase = ?
                ORDER BY FIELD(dia,'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'), hora_entrada";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $idClase);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        return $rows ?: [];
    }

    public static function create(array $data): int
    {
        $horaEntrada = $data['hora_entrada'] ?? '';
        $horaSalida = $data['hora_salida'] ?? '';
        $dia = $data['dia'] ?? '';
        $idClase = (int)($data['id_clase'] ?? 0);

        $sql = "INSERT INTO horario (hora_entrada, hora_salida, id_clase, dia) VALUES (?, ?, ?, ?)";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssis', $horaEntrada, $horaSalida, $idClase, $dia);
        $stmt->execute();
        return (int)db()->insert_id;
    }

    public static function update(int $id, array $data): void
    {
        $horaEntrada = $data['hora_entrada'] ?? '';
        $horaSalida = $data['hora_salida'] ?? '';
        $dia = $data['dia'] ?? '';
        $idClase = (int)($data['id_clase'] ?? 0);

        $sql = "UPDATE horario SET hora_entrada=?, hora_salida=?, id_clase=?, dia=? WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('ssisi', $horaEntrada, $horaSalida, $idClase, $dia, $id);
        $stmt->execute();
    }

    public static function delete(int $id): void
    {
        $sql = "DELETE FROM horario WHERE id=?";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
    }
}
