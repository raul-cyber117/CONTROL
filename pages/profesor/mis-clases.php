<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_PROFESOR]);

require_once __DIR__ . '/../../models/ProfesorModel.php';
require_once __DIR__ . '/../../models/ClaseProfesorCursoModel.php';
require_once __DIR__ . '/../../models/AsistenciaModel.php';

$user = current_user();
$prof = ProfesorModel::findByUserId((int)$user['id']);
$idProfesor = (int)($prof['id_profesor'] ?? 0);
$clases = $idProfesor ? ClaseProfesorCursoModel::clasesByProfesor($idProfesor) : [];

$idClase = (int)($_GET['id_clase'] ?? 0);
$selected = null;
foreach ($clases as $c) {
    if ((int)$c['id'] === $idClase) {
        $selected = $c;
        break;
    }
}

$alumnos = $selected ? ClaseProfesorCursoModel::alumnosByClase($idClase) : [];
$ausentesHoy = $selected ? AsistenciaModel::absentByClase($idClase, date('Y-m-d')) : [];

$pageTitle = 'Mis clases';
include __DIR__ . '/../../includes/header.php';
?>

<div class="row g-3">
    <div class="col-12 col-xl-4">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <h5 class="mb-0">Clases asignadas</h5>
                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear</a>
            </div>
            <?php if (!$idProfesor): ?>
                <div class="alert alert-warning mb-0">Tu usuario no está vinculado como profesor.</div>
            <?php elseif (!$clases): ?>
                <div class="alert alert-info mb-0">No tienes clases asignadas todavía.</div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($clases as $c): ?>
                        <a class="list-group-item list-group-item-action <?= $idClase === (int)$c['id'] ? 'active' : '' ?>"
                           href="<?= BASE_URL ?>pages/profesor/mis-clases.php?id_clase=<?= (int)$c['id'] ?>">
                            <div class="fw-bold"><?= e($c['grado'] . ' ' . $c['seccion']) ?></div>
                            <div class="small"><?= e($c['carrera'] ?? '') ?></div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <h5 class="mb-0">Alumnos <?= $selected ? ('- ' . e($selected['grado'] . ' ' . $selected['seccion'])) : '' ?></h5>
                <?php if ($selected): ?>
                    <a class="btn btn-outline-primary btn-sm" href="<?= BASE_URL ?>pages/profesor/asistencias.php?id_clase=<?= (int)$idClase ?>"><i class="fa-solid fa-clipboard-check me-2"></i>Ver asistencias</a>
                <?php endif; ?>
            </div>

            <?php if (!$selected): ?>
                <div class="alert alert-info mb-0">Selecciona una clase para ver alumnos y ausentes.</div>
            <?php else: ?>
                <div class="row g-3">
                    <div class="col-12 col-lg-7">
                        <div class="table-responsive">
                            <table class="table table-striped datatable" data-buttons="0">
                                <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Alumno</th>
                                    <th>Usuario</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($alumnos as $a): ?>
                                    <tr>
                                        <td><?= (int)$a['id_alumno'] ?></td>
                                        <td><?= e($a['nombre'] . ' ' . $a['apellido']) ?></td>
                                        <td><?= e($a['usuario']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="p-3 rounded-4 bg-body-tertiary">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="fw-bold">Ausentes hoy</div>
                                <span class="badge text-bg-secondary"><?= count($ausentesHoy) ?></span>
                            </div>
                            <div class="small text-muted mb-2"><?= e(date('Y-m-d')) ?></div>
                            <?php if (!$ausentesHoy): ?>
                                <div class="alert alert-success mb-0">Sin ausentes.</div>
                            <?php else: ?>
                                <ul class="mb-0">
                                    <?php foreach ($ausentesHoy as $x): ?>
                                        <li><?= e($x['nombre'] . ' ' . $x['apellido']) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
