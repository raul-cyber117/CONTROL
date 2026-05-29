<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/AsistenciaModel.php';
require_once __DIR__ . '/../../models/ClaseModel.php';

$clases = ClaseModel::listAll();
$fecha = $_GET['fecha'] ?? date('Y-m-d');
$idClase = (int)($_GET['id_clase'] ?? 0);

$filters = [];
if ($fecha) $filters['fecha'] = $fecha;
if ($idClase > 0) $filters['id_clase'] = $idClase;

$asistencias = AsistenciaModel::list($filters);
$ausentes = ($idClase > 0 && $fecha) ? AsistenciaModel::absentByClase($idClase, $fecha) : [];

$pageTitle = 'Asistencias';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Asistencias</h4>
        <div class="text-muted small">Búsqueda, filtros y exportación (PDF/Excel)</div>
    </div>
    <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear QR</a>
</div>

<div class="card p-3 mb-3">
    <form class="row g-3 align-items-end" method="GET">
        <div class="col-12 col-md-4">
            <label class="form-label">Fecha</label>
            <input class="form-control" type="date" name="fecha" value="<?= e($fecha) ?>">
        </div>
        <div class="col-12 col-md-6">
            <label class="form-label">Clase</label>
            <select class="form-select" name="id_clase">
                <option value="0">Todas</option>
                <?php foreach ($clases as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= $idClase === (int)$c['id'] ? 'selected' : '' ?>>
                        <?= e($c['grado'] . ' ' . $c['seccion'] . ($c['carrera'] ? (' - ' . $c['carrera']) : '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-2 d-grid">
            <button class="btn btn-primary" type="submit"><i class="fa-solid fa-filter me-2"></i>Filtrar</button>
        </div>
    </form>
</div>

<div class="row g-3">
    <div class="col-12 col-xl-8">
        <div class="card p-3">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <h5 class="mb-0">Registros</h5>
                <span class="badge text-bg-secondary">Total: <?= count($asistencias) ?></span>
            </div>
            <div class="table-responsive">
                <table class="table table-striped datatable">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Alumno</th>
                        <th>Clase</th>
                        <th>Estado</th>
                        <th>Método</th>
                        <th>Dispositivo</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($asistencias as $a): ?>
                        <tr>
                            <td><?= (int)$a['id'] ?></td>
                            <td><?= e($a['fecha']) ?></td>
                            <td><?= e($a['hora']) ?></td>
                            <td><?= e($a['nombre'] . ' ' . $a['apellido']) ?></td>
                            <td><?= e($a['grado'] . ' ' . $a['seccion'] . ($a['carrera'] ? (' - ' . $a['carrera']) : '')) ?></td>
                            <td><span class="badge text-bg-success text-uppercase"><?= e($a['estado']) ?></span></td>
                            <td><?= e($a['metodo']) ?></td>
                            <td><?= e($a['dispositivo'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="small text-muted mt-2">Tip: Usa los botones para exportar a Excel/PDF.</div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card p-3">
            <h5 class="mb-2">Ausentes</h5>
            <?php if ($idClase <= 0): ?>
                <div class="alert alert-info mb-0">Selecciona una clase para ver ausentes.</div>
            <?php else: ?>
                <?php if (!$ausentes): ?>
                    <div class="alert alert-success mb-0">No hay ausentes para la fecha seleccionada.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped datatable" data-buttons="0">
                            <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Usuario</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($ausentes as $x): ?>
                                <tr>
                                    <td><?= e($x['nombre'] . ' ' . $x['apellido']) ?></td>
                                    <td><?= e($x['usuario']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
