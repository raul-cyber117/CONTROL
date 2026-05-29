<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ALUMNO]);

require_once __DIR__ . '/../../models/AlumnoModel.php';
require_once __DIR__ . '/../../models/HorarioModel.php';

$user = current_user();
$al = AlumnoModel::findByUserId((int)$user['id']);
$idAlumno = (int)($al['id_alumno'] ?? 0);
$idClase = (int)($al['id_clase'] ?? 0);

$horarios = ($idAlumno && $idClase) ? HorarioModel::listByClase($idClase) : [];

$pageTitle = 'Horarios (Alumno)';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Horarios</h4>
        <div class="text-muted small">Horario de tu clase</div>
    </div>
</div>

<?php if (!$idAlumno): ?>
    <div class="alert alert-warning">Tu usuario no está vinculado como alumno.</div>
<?php else: ?>
    <div class="card p-3">
        <?php if (!$horarios): ?>
            <div class="alert alert-info mb-0">No hay horarios registrados para tu clase.</div>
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

