<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/ClaseProfesorCursoModel.php';
require_once __DIR__ . '/../../models/ClaseModel.php';
require_once __DIR__ . '/../../models/ProfesorModel.php';
require_once __DIR__ . '/../../models/CursoModel.php';

$clases = ClaseModel::listAll();
$profesores = ProfesorModel::listAll();
$cursos = CursoModel::listAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'CSRF inválido.']);
        redirect('pages/admin/asignaciones.php');
    }

    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create') {
            $idClase = (int)($_POST['id_clase'] ?? 0);
            $idProfesor = (int)($_POST['id_profesor'] ?? 0);
            $idCurso = (int)($_POST['id_curso'] ?? 0);
            if ($idClase <= 0 || $idProfesor <= 0 || $idCurso <= 0) {
                throw new RuntimeException('Completa todos los campos.');
            }
            ClaseProfesorCursoModel::create($idClase, $idProfesor, $idCurso);
            flash_set('swal', ['icon' => 'success', 'title' => 'Asignado', 'text' => 'Relación creada.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'delete') {
            ClaseProfesorCursoModel::delete((int)($_POST['id'] ?? 0));
            flash_set('swal', ['icon' => 'success', 'title' => 'Eliminado', 'text' => 'Relación eliminada.', 'timer' => 1500, 'showConfirmButton' => false]);
        }
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }
    redirect('pages/admin/asignaciones.php');
}

$rels = ClaseProfesorCursoModel::listAll();
$pageTitle = 'Asignaciones';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Asignaciones</h4>
        <div class="text-muted small">Clase ↔ Profesor ↔ Curso</div>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate"><i class="fa-solid fa-plus me-2"></i>Nueva asignación</button>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-striped datatable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Clase</th>
                <th>Profesor</th>
                <th>Curso</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rels as $r): ?>
                <tr>
                    <td><?= (int)$r['id'] ?></td>
                    <td><?= e($r['grado'] . ' ' . $r['seccion'] . ($r['carrera'] ? (' - ' . $r['carrera']) : '')) ?></td>
                    <td><?= e($r['prof_nombre'] . ' ' . $r['prof_apellido']) ?></td>
                    <td><?= e($r['curso_nombre']) ?></td>
                    <td class="text-nowrap">
                        <form class="d-inline form-delete" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nueva asignación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Clase</label>
                            <select class="form-select" name="id_clase" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($clases as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= e($c['grado'] . ' ' . $c['seccion'] . ($c['carrera'] ? (' - ' . $c['carrera']) : '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Profesor</label>
                            <select class="form-select" name="id_profesor" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($profesores as $p): ?>
                                    <option value="<?= (int)$p['id_profesor'] ?>"><?= e($p['nombre'] . ' ' . $p['apellido']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Curso</label>
                            <select class="form-select" name="id_curso" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($cursos as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= e($c['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" type="submit">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
  document.querySelectorAll('.form-delete').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Eliminar asignación?', text: 'Esta acción no se puede deshacer.' });
      if (ok) form.submit();
    });
  });
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

