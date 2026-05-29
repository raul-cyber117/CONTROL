<?php
require_once __DIR__ . '/Db.php';

class AsistenciaModel
{
    private static function todayDiaEnum(): string
    {
        // 1 (Lunes) .. 7 (Domingo)
        $n = (int)date('N');
        $map = [
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miércoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sábado',
            7 => 'Domingo',
        ];
        return $map[$n] ?? 'Lunes';
    }

    private static function horaSalidaSegunHorario(int $idClase): ?string
    {
        $dia = self::todayDiaEnum();

        $sqlH = "SELECT hora_salida
                 FROM horario
                 WHERE id_clase = ? AND dia = ?
                 ORDER BY hora_salida DESC
                 LIMIT 1";
        $stmtH = db()->prepare($sqlH);
        $stmtH->bind_param('is', $idClase, $dia);
        $stmtH->execute();
        $rowH = $stmtH->get_result()->fetch_assoc();
        $horaSalida = $rowH['hora_salida'] ?? null;

        return $horaSalida ? (string)$horaSalida : null;
    }

    /**
     * Regla: si se registra después de +40 min de la hora_entrada => 'tarde'.
     */
    private static function estadoSegunHorario(int $idClase, string $fecha, string $horaActual): string
    {
        $dia = self::todayDiaEnum();

        $sqlH = "SELECT hora_entrada
                 FROM horario
                 WHERE id_clase = ? AND dia = ?
                 ORDER BY hora_entrada ASC
                 LIMIT 1";
        $stmtH = db()->prepare($sqlH);
        $stmtH->bind_param('is', $idClase, $dia);
        $stmtH->execute();
        $rowH = $stmtH->get_result()->fetch_assoc();
        $horaEntrada = $rowH['hora_entrada'] ?? null;

        if (!$horaEntrada) {
            return 'presente';
        }

        $entrada = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', "{$fecha} {$horaEntrada}");
        $actual = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', "{$fecha} {$horaActual}");
        if (!$entrada || !$actual) {
            return 'presente';
        }

        $limite = $entrada->modify('+40 minutes');
        if (!$limite) {
            return 'presente';
        }

        return $actual->getTimestamp() > $limite->getTimestamp() ? 'tarde' : 'presente';
    }

    public static function countToday(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM control_asistencia WHERE fecha = CURDATE()";
        $row = db()->query($sql)->fetch_assoc();
        return (int)($row['total'] ?? 0);
    }

    public static function list(array $filters = []): array
    {
        $where = [];
        $types = '';
        $params = [];

        if (!empty($filters['fecha'])) {
            $where[] = "ca.fecha = ?";
            $types .= 's';
            $params[] = $filters['fecha'];
        }
        if (!empty($filters['id_clase'])) {
            $where[] = "a.id_clase = ?";
            $types .= 'i';
            $params[] = (int)$filters['id_clase'];
        }
        if (!empty($filters['id_profesor'])) {
            // Solo asistencias de clases asignadas al profesor
            $where[] = "a.id_clase IN (SELECT id_clase FROM clase_profesor_curso WHERE id_profesor = ?)";
            $types .= 'i';
            $params[] = (int)$filters['id_profesor'];
        }
        if (!empty($filters['id_alumno'])) {
            $where[] = "ca.id_alumno = ?";
            $types .= 'i';
            $params[] = (int)$filters['id_alumno'];
        }

        $whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

        $sql = "SELECT ca.id, ca.fecha, ca.hora, ca.estado, ca.metodo, ca.dispositivo,
                       a.id AS id_alumno,
                       u.nombre, u.apellido, u.usuario,
                       c.grado, c.seccion, car.nombre AS carrera
                FROM control_asistencia ca
                INNER JOIN alumnos a ON a.id = ca.id_alumno
                INNER JOIN usuarios u ON u.id = a.id_usuario
                INNER JOIN clase c ON c.id = a.id_clase
                LEFT JOIN carreras car ON car.id = c.id_carrera
                $whereSql
                ORDER BY ca.fecha DESC, ca.hora DESC
                LIMIT 2000";

        if (!$where) {
            $res = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
            return $res ?: [];
        }

        $stmt = db()->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        return $rows ?: [];
    }

    public static function registerFromQr(string $qrCode, string $deviceInfo): array
    {
        $sqlQ = "SELECT id_alumno, estado FROM codigo_qr WHERE codigo = ? LIMIT 1";
        $stmtQ = db()->prepare($sqlQ);
        $stmtQ->bind_param('s', $qrCode);
        $stmtQ->execute();
        $resQ = $stmtQ->get_result();
        $qr = $resQ ? $resQ->fetch_assoc() : null;

        if (!$qr) {
            return ['ok' => false, 'message' => 'QR no existe o no es válido.'];
        }
        if ((int)$qr['estado'] !== 1) {
            return ['ok' => false, 'message' => 'QR inactivo.'];
        }

        $idAlumno = (int)$qr['id_alumno'];

        // Validar que el alumno/usuario esté activo
        $sqlS = "SELECT u.estado, a.id_clase
                 FROM alumnos a
                 INNER JOIN usuarios u ON u.id = a.id_usuario
                 WHERE a.id = ?
                 LIMIT 1";
        $stmtS = db()->prepare($sqlS);
        $stmtS->bind_param('i', $idAlumno);
        $stmtS->execute();
        $rowS = $stmtS->get_result()->fetch_assoc();
        if (!$rowS) {
            return ['ok' => false, 'message' => 'Alumno no encontrado.'];
        }
        if ((int)$rowS['estado'] !== 1) {
            return ['ok' => false, 'message' => 'Alumno inactivo.'];
        }

        $fecha = date('Y-m-d');
        $hora = date('H:i:s');
        $idClase = (int)($rowS['id_clase'] ?? 0);
        $metodo = 'qr';
        $dispositivo = substr($deviceInfo, 0, 255);

        $sqlE = "SELECT id, hora
                 FROM control_asistencia
                 WHERE id_alumno = ? AND fecha = ?
                 LIMIT 1";
        $stmtE = db()->prepare($sqlE);
        $stmtE->bind_param('is', $idAlumno, $fecha);
        $stmtE->execute();
        $rowE = $stmtE->get_result()->fetch_assoc();

        // 1) Primera lectura del día = entrada
        if (!$rowE) {
            $estado = $idClase ? self::estadoSegunHorario($idClase, $fecha, $hora) : 'presente';

            $sqlA = "INSERT INTO control_asistencia (id_alumno, fecha, hora, estado, metodo, dispositivo)
                     VALUES (?, ?, ?, ?, ?, ?)";
            try {
                $stmtA = db()->prepare($sqlA);
                $stmtA->bind_param('isssss', $idAlumno, $fecha, $hora, $estado, $metodo, $dispositivo);
                $stmtA->execute();
            } catch (mysqli_sql_exception $e) {
                // 1062 = duplicate key (uq_alumno_fecha)
                if ((int)$e->getCode() === 1062) {
                    $stmtE->execute();
                    $rowE = $stmtE->get_result()->fetch_assoc();
                } else {
                    throw $e;
                }
            }

            if (!$rowE) {
                $estadoLabel = ucfirst($estado);
                return ['ok' => true, 'message' => "Alumno ID: {$idAlumno}<br>Fecha: {$fecha}<br>Hora entrada: {$hora}<br>Estado: {$estadoLabel}"];
            }

            // Si ocurrió un duplicado, continuamos como salida (segunda lectura)
        }

        // 2) Segunda lectura del día = salida (con restricciones)
        $idAsistencia = (int)$rowE['id'];
        $horaSalidaRegistrada = null;
        try {
            $sqlHS = "SELECT hora_salida FROM control_asistencia WHERE id = ? LIMIT 1";
            $stmtHS = db()->prepare($sqlHS);
            $stmtHS->bind_param('i', $idAsistencia);
            $stmtHS->execute();
            $rowHS = $stmtHS->get_result()->fetch_assoc();
            $horaSalidaRegistrada = $rowHS['hora_salida'] ?? null;
        } catch (mysqli_sql_exception $e) {
            // 1054 = Unknown column (falta actualización de schema)
            if ((int)$e->getCode() === 1054) {
                return ['ok' => false, 'message' => 'No se puede registrar salida: falta actualizar la base de datos (columna hora_salida).'];
            }
            throw $e;
        }

        if ($horaSalidaRegistrada) {
            return ['ok' => false, 'message' => 'La salida ya fue registrada hoy.'];
        }

        if (!$idClase) {
            return ['ok' => false, 'message' => 'No se pudo determinar la clase del alumno para validar horario.'];
        }

        $horaSalida = self::horaSalidaSegunHorario($idClase);
        if (!$horaSalida) {
            return ['ok' => false, 'message' => 'No hay horario de salida configurado para hoy.'];
        }

        $actual = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', "{$fecha} {$hora}");
        $salida = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', "{$fecha} {$horaSalida}");
        $limite = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', "{$fecha} 18:00:00");
        if (!$actual || !$salida || !$limite) {
            return ['ok' => false, 'message' => 'No se pudo validar la hora de salida.'];
        }

        $inicio = $salida->modify('-30 minutes');
        if (!$inicio) {
            return ['ok' => false, 'message' => 'No se pudo calcular la ventana de salida.'];
        }

        if ($actual->getTimestamp() < $inicio->getTimestamp()) {
            $desde = $inicio->format('H:i');
            return ['ok' => false, 'message' => "Aún no es hora de salida. Disponible desde {$desde}."];
        }
        if ($actual->getTimestamp() > $limite->getTimestamp()) {
            return ['ok' => false, 'message' => 'El escaneo de salida está disponible hasta las 18:00.'];
        }

        try {
            $sqlU = "UPDATE control_asistencia
                     SET hora_salida = ?, dispositivo_salida = ?
                     WHERE id = ?
                     LIMIT 1";
            $stmtU = db()->prepare($sqlU);
            $stmtU->bind_param('ssi', $hora, $dispositivo, $idAsistencia);
            $stmtU->execute();
        } catch (mysqli_sql_exception $e) {
            if ((int)$e->getCode() === 1054) {
                return ['ok' => false, 'message' => 'No se puede registrar salida: falta actualizar la base de datos (columnas hora_salida/dispositivo_salida).'];
            }
            throw $e;
        }

        return ['ok' => true, 'message' => "El alumno ya salió.<br>Fecha: {$fecha}<br>Hora salida: {$hora}"];
    }

    public static function absentByClase(int $idClase, string $fecha): array
    {
        // Alumnos de la clase que no tienen asistencia en esa fecha
        $sql = "SELECT a.id AS id_alumno, u.nombre, u.apellido, u.usuario
                FROM alumnos a
                INNER JOIN usuarios u ON u.id = a.id_usuario
                WHERE a.id_clase = ?
                  AND a.id NOT IN (
                    SELECT id_alumno FROM control_asistencia WHERE fecha = ?
                  )
                ORDER BY u.apellido, u.nombre";
        $stmt = db()->prepare($sql);
        $stmt->bind_param('is', $idClase, $fecha);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        return $rows ?: [];
    }

    public static function monthlyCountsCurrentYear(): array
    {
        $sql = "SELECT MONTH(fecha) AS m, COUNT(*) AS total
                FROM control_asistencia
                WHERE YEAR(fecha) = YEAR(CURDATE())
                GROUP BY MONTH(fecha)
                ORDER BY MONTH(fecha)";
        $rows = db()->query($sql)->fetch_all(MYSQLI_ASSOC);
        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r['m']] = (int)$r['total'];
        }
        return $map;
    }
}
