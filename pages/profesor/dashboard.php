<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_PROFESOR]);

require_once __DIR__ . '/../../models/ProfesorModel.php';
require_once __DIR__ . '/../../models/ClaseProfesorCursoModel.php';
require_once __DIR__ . '/../../models/AsistenciaModel.php';

$pageTitle = 'Dashboard (Profesor)';

$user = current_user();
$prof = ProfesorModel::findByUserId((int)$user['id']);
$idProfesor = (int)($prof['id_profesor'] ?? 0);

$clases = $idProfesor ? ClaseProfesorCursoModel::clasesByProfesor($idProfesor) : [];
$asistenciasHoy = $idProfesor ? count(AsistenciaModel::list(['fecha' => date('Y-m-d'), 'id_profesor' => $idProfesor])) : 0;

include __DIR__ . '/../../includes/header.php';
?>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Mis clases</div>
                    <div class="fs-3 fw-bold"><?= count($clases) ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-school"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Asistencias hoy (mis clases)</div>
                    <div class="fs-3 fw-bold"><?= (int)$asistenciasHoy ?></div>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-clipboard-check"></i></div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card p-3 stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Acción rápida</div>
                    <a class="btn btn-outline-primary mt-2" href="<?= BASE_URL ?>pages/profesor/asistencias.php"><i class="fa-solid fa-magnifying-glass me-2"></i>Consultar</a>
                </div>
                <div class="stat-icon"><i class="fa-solid fa-filter"></i></div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <h5 class="mb-0">Mis clases</h5>
                <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear QR</a>
            </div>
            <?php if (!$idProfesor): ?>
                <div class="alert alert-warning mb-0">Este usuario no tiene registro en <b>profesores</b>. Pide al administrador que lo vincule.</div>
            <?php elseif (!$clases): ?>
                <div class="alert alert-info mb-0">No tienes clases asignadas todavía.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped datatable" data-buttons="0">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Grado</th>
                            <th>Sección</th>
                            <th>Carrera</th>
                            <th>Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($clases as $c): ?>
                            <tr>
                                <td><?= (int)$c['id'] ?></td>
                                <td><?= e($c['grado']) ?></td>
                                <td><?= e($c['seccion']) ?></td>
                                <td><?= e($c['carrera'] ?? '') ?></td>
                                <td>
                                    <a class="btn btn-sm btn-outline-primary" href="<?= BASE_URL ?>pages/profesor/asistencias.php?id_clase=<?= (int)$c['id'] ?>"><i class="fa-solid fa-clipboard-check me-2"></i>Asistencias</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
