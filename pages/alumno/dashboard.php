<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ALUMNO]);

require_once __DIR__ . '/../../models/AlumnoModel.php';
require_once __DIR__ . '/../../models/Db.php';

$pageTitle = 'Dashboard (Alumno)';

$user = current_user();
$al = AlumnoModel::findByUserId((int)$user['id']);
$idAlumno = (int)($al['id_alumno'] ?? 0);

$stats = ['total' => 0, 'presente' => 0, 'tarde' => 0, 'justificado' => 0];
if ($idAlumno) {
    $sql = "SELECT
              COUNT(*) AS total,
              SUM(estado='presente') AS presente,
              SUM(estado='tarde') AS tarde,
              SUM(estado='justificado') AS justificado
            FROM control_asistencia
            WHERE id_alumno = ?";
    $stmt = db()->prepare($sql);
    $stmt->bind_param('i', $idAlumno);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stats = [
        'total' => (int)($row['total'] ?? 0),
        'presente' => (int)($row['presente'] ?? 0),
        'tarde' => (int)($row['tarde'] ?? 0),
        'justificado' => (int)($row['justificado'] ?? 0),
    ];
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="row g-3">
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Mis registros</div>
                    <div class="fs-3 fw-bold"><?= (int)$stats['total'] ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Presente</div>
                    <div class="fs-3 fw-bold"><?= (int)$stats['presente'] ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Tarde</div>
                    <div class="fs-3 fw-bold"><?= (int)$stats['tarde'] ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Justificado</div>
                    <div class="fs-3 fw-bold"><?= (int)$stats['justificado'] ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-file-signature"></i></div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <h5 class="mb-0">Acciones</h5>
                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear QR</a>
            </div>
            <div class="d-grid d-md-flex gap-2 mt-3">
                <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/alumno/mis-asistencias.php"><i class="fa-solid fa-list me-2"></i>Ver historial</a>
                <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/alumno/horarios.php"><i class="fa-solid fa-clock me-2"></i>Ver horarios</a>
            </div>
            <?php if (!$idAlumno): ?>
                <div class="alert alert-warning mt-3 mb-0">Este usuario no tiene registro en <b>alumnos</b>. Pide al administrador que lo vincule.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
