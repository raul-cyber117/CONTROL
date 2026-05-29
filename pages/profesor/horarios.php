<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_PROFESOR]);

require_once __DIR__ . '/../../models/ProfesorModel.php';
require_once __DIR__ . '/../../models/ClaseProfesorCursoModel.php';
require_once __DIR__ . '/../../models/HorarioModel.php';

$user = current_user();
$prof = ProfesorModel::findByUserId((int)$user['id']);
$idProfesor = (int)($prof['id_profesor'] ?? 0);
$clases = $idProfesor ? ClaseProfesorCursoModel::clasesByProfesor($idProfesor) : [];

$idClase = (int)($_GET['id_clase'] ?? 0);
$allowedClassIds = array_map(fn($c) => (int)$c['id'], $clases);
if ($idClase > 0 && !in_array($idClase, $allowedClassIds, true)) {
    $idClase = 0;
}

$horarios = $idClase > 0 ? HorarioModel::listByClase($idClase) : [];

$pageTitle = 'Horarios (Profesor)';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Horarios</h4>
        <div class="text-muted small">Consulta de horarios por clase</div>
    </div>
</div>

<?php if (!$idProfesor): ?>
    <div class="alert alert-warning">Tu usuario no está vinculado como profesor.</div>
<?php else: ?>
    <div class="card p-3 mb-3">
        <form class="row g-3 align-items-end" method="GET">
            <div class="col-12 col-md-10">
                <label class="form-label">Clase</label>
                <select class="form-select" name="id_clase" required>
                    <option value="">Seleccione...</option>
                    <?php foreach ($clases as $c): ?>
                        <option value="<?= (int)$c['id'] ?>" <?= $idClase === (int)$c['id'] ? 'selected' : '' ?>>
                            <?= e($c['grado'] . ' ' . $c['seccion'] . ($c['carrera'] ? (' - ' . $c['carrera']) : '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button class="btn btn-primary" type="submit"><i class="fa-solid fa-eye me-2"></i>Ver</button>
            </div>
        </form>
    </div>

    <div class="card p-3">
        <?php if ($idClase <= 0): ?>
            <div class="alert alert-info mb-0">Selecciona una clase para ver su horario.</div>
        <?php elseif (!$horarios): ?>
            <div class="alert alert-warning mb-0">No hay horarios registrados para esta clase.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped datatable" data-buttons="0">
                    <thead>
                    <tr>
                        <th>Día</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($horarios as $h): ?>
                        <tr>
                            <td><?= e($h['dia']) ?></td>
                            <td><?= e($h['hora_entrada']) ?></td>
                            <td><?= e($h['hora_salida']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

