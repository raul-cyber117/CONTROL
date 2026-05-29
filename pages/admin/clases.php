<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/ClaseModel.php';
require_once __DIR__ . '/../../models/CarreraModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'CSRF inválido.']);
        redirect('pages/admin/clases.php');
    }
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create') {
            ClaseModel::create($_POST);
            flash_set('swal', ['icon' => 'success', 'title' => 'Creado', 'text' => 'Clase creada.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'update') {
            ClaseModel::update((int)($_POST['id'] ?? 0), $_POST);
            flash_set('swal', ['icon' => 'success', 'title' => 'Actualizado', 'text' => 'Clase actualizada.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'delete') {
            ClaseModel::delete((int)($_POST['id'] ?? 0));
            flash_set('swal', ['icon' => 'success', 'title' => 'Eliminado', 'text' => 'Clase eliminada.', 'timer' => 1500, 'showConfirmButton' => false]);
        }
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }
    redirect('pages/admin/clases.php');
}

$clases = ClaseModel::listAll();
$carreras = CarreraModel::listAll(true);
$pageTitle = 'Clases';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Clases</h4>
        <div class="text-muted small">Grado / Sección / Carrera</div>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate"><i class="fa-solid fa-plus me-2"></i>Nueva clase</button>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-striped datatable">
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
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary btn-edit" data-clase='<?= e(json_encode($c, JSON_UNESCAPED_UNICODE)) ?>' data-bs-toggle="modal" data-bs-target="#modalEdit"><i class="fa-solid fa-pen-to-square"></i></button>
                        <form class="d-inline form-delete" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Crear -->
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nueva clase</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Grado</label>
                            <input class="form-control" name="grado" required placeholder="Ej: 1ro Básico">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Sección</label>
                            <input class="form-control" name="seccion" required placeholder="Ej: A">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Carrera (opcional)</label>
                            <select class="form-select" name="id_carrera">
                                <option value="0">Sin carrera</option>
                                <?php foreach ($carreras as $car): ?>
                                    <option value="<?= (int)$car['id'] ?>"><?= e($car['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">Gestiona el catálogo en <a href="<?= BASE_URL ?>pages/admin/carreras.php">Carreras</a>.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary" type="submit">Crear</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Editar -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar clase</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Grado</label>
                            <input class="form-control" name="grado" id="edit_grado" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Sección</label>
                            <input class="form-control" name="seccion" id="edit_seccion" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Carrera</label>
                            <select class="form-select" name="id_carrera" id="edit_id_carrera">
                                <option value="0">Sin carrera</option>
                                <?php foreach ($carreras as $car): ?>
                                    <option value="<?= (int)$car['id'] ?>"><?= e($car['nombre']) ?></option>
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
  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-edit');
    if (!btn) return;
    const c = JSON.parse(btn.getAttribute('data-clase'));
    document.getElementById('edit_id').value = c.id;
    document.getElementById('edit_grado').value = c.grado;
    document.getElementById('edit_seccion').value = c.seccion;
    document.getElementById('edit_id_carrera').value = String(c.id_carrera || 0);
  });

  document.querySelectorAll('.form-delete').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Eliminar clase?', text: 'Esta acción no se puede deshacer.' });
      if (ok) form.submit();
    });
  });
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
