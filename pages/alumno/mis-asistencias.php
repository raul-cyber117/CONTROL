<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ALUMNO]);

require_once __DIR__ . '/../../models/AlumnoModel.php';
require_once __DIR__ . '/../../models/AsistenciaModel.php';

$user = current_user();
$al = AlumnoModel::findByUserId((int)$user['id']);
$idAlumno = (int)($al['id_alumno'] ?? 0);

$fecha = $_GET['fecha'] ?? '';
$filters = ['id_alumno' => $idAlumno];
if ($fecha !== '') $filters['fecha'] = $fecha;

$asistencias = $idAlumno ? AsistenciaModel::list($filters) : [];

$pageTitle = 'Mis asistencias';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Mis asistencias</h4>
        <div class="text-muted small">Historial personal</div>
    </div>
    <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear QR</a>
</div>

<?php if (!$idAlumno): ?>
    <div class="alert alert-warning">Tu usuario no está vinculado como alumno.</div>
<?php else: ?>
    <div class="card p-3 mb-3">
        <form class="row g-3 align-items-end" method="GET">
            <div class="col-12 col-md-10">
                <label class="form-label">Filtrar por fecha (opcional)</label>
                <input class="form-control" type="date" name="fecha" value="<?= e($fecha) ?>">
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter me-2"></i>Filtrar</button>
            </div>
        </form>
    </div>

    <div class="card p-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
            <h5 class="mb-0">Registros</h5>
            <span class="badge text-bg-secondary">Total: <?= count($asistencias) ?></span>
        </div>
        <div class="table-responsive">
            <table class="table table-striped datatable">
                <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Estado</th>
                    <th>Método</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($asistencias as $a): ?>
                    <tr>
                        <td><?= e($a['fecha']) ?></td>
                        <td><?= e($a['hora']) ?></td>
                        <td><span class="badge text-bg-success text-uppercase"><?= e($a['estado']) ?></span></td>
                        <td><?= e($a['metodo']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
