<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/UserModel.php';
require_once __DIR__ . '/../../models/AsistenciaModel.php';
require_once __DIR__ . '/../../models/ClaseModel.php';

$pageTitle = 'Dashboard (Admin)';

$totalAlumnos = UserModel::countByRole(ROLE_ALUMNO);
$totalProfesores = UserModel::countByRole(ROLE_PROFESOR);
$asistenciasHoy = AsistenciaModel::countToday();

// Para ausentes hoy: requiere seleccionar clase (se muestra en asistencias)
$clases = ClaseModel::listAll();

// Datos de gráfica mensual
$months = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
$map = AsistenciaModel::monthlyCountsCurrentYear();
$values = [];
foreach (range(1, 12) as $m) {
    $values[] = $map[$m] ?? 0;
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="row g-3">
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total alumnos</div>
                    <div class="fs-3 fw-bold"><?= (int)$totalAlumnos ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total profesores</div>
                    <div class="fs-3 fw-bold"><?= (int)$totalProfesores ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Asistencias hoy</div>
                    <div class="fs-3 fw-bold"><?= (int)$asistenciasHoy ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-3">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Acción rápida</div>
                    <a class="btn btn-primary mt-2" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear</a>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-qrcode"></i></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <h5 class="mb-0">Asistencias mensuales (año actual)</h5>
                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>pages/admin/asistencias.php"><i class="fa-solid fa-arrow-right me-2"></i>Ver asistencias</a>
            </div>
            <canvas id="monthlyAttendanceChart" height="110"></canvas>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card p-3">
            <h5 class="mb-2">Accesos</h5>
            <div class="d-grid gap-2">
                <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/admin/alumnos.php"><i class="fa-solid fa-user-graduate me-2"></i>Gestionar alumnos</a>
                <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/admin/profesores.php"><i class="fa-solid fa-chalkboard-user me-2"></i>Gestionar profesores</a>
                <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/admin/qrs.php"><i class="fa-solid fa-qrcode me-2"></i>QR de alumnos</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/clases.php"><i class="fa-solid fa-layer-group me-2"></i>Clases</a>
            </div>
        </div>
    </div>
</div>

<script>
  window.DASHBOARD_DATA = <?= json_encode(['monthLabels' => $months, 'monthValues' => $values], JSON_UNESCAPED_UNICODE) ?>;
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
