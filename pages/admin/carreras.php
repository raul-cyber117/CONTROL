<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/CarreraModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'CSRF inválido.']);
        redirect('pages/admin/carreras.php');
    }
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create') {
            CarreraModel::create($_POST);
            flash_set('swal', ['icon' => 'success', 'title' => 'Creada', 'text' => 'Carrera creada.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'update') {
            CarreraModel::update((int)($_POST['id'] ?? 0), $_POST);
            flash_set('swal', ['icon' => 'success', 'title' => 'Actualizada', 'text' => 'Carrera actualizada.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'delete') {
            CarreraModel::delete((int)($_POST['id'] ?? 0));
            flash_set('swal', ['icon' => 'success', 'title' => 'Eliminada', 'text' => 'Carrera eliminada.', 'timer' => 1500, 'showConfirmButton' => false]);
        }
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }
    redirect('pages/admin/carreras.php');
}

$carreras = CarreraModel::listAll();
$pageTitle = 'Carreras';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Carreras</h4>
        <div class="text-muted small">Catálogo de carreras (para asignar a clases)</div>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate"><i class="fa-solid fa-plus me-2"></i>Nueva carrera</button>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-striped datatable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($carreras as $c): ?>
                <tr>
                    <td><?= (int)$c['id'] ?></td>
                    <td><?= e($c['nombre']) ?></td>
                    <td><?= e($c['descripcion'] ?? '') ?></td>
                    <td>
                        <?php if ((int)$c['estado'] === 1): ?>
                            <span class="badge text-bg-success">Activa</span>
                        <?php else: ?>
                            <span class="badge text-bg-secondary">Inactiva</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary btn-edit"
                                data-carrera='<?= e(json_encode($c, JSON_UNESCAPED_UNICODE)) ?>'
                                data-bs-toggle="modal" data-bs-target="#modalEdit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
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
                <h5 class="modal-title">Nueva carrera</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" name="nombre" required maxlength="60" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 60)">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" name="descripcion" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado" required>
                                <option value="1" selected>Activa</option>
                                <option value="0">Inactiva</option>
                            </select>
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
                <h5 class="modal-title">Editar carrera</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" name="nombre" id="edit_nombre" required maxlength="60" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 60)">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" name="descripcion" id="edit_descripcion" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado" id="edit_estado" required>
                                <option value="1">Activa</option>
                                <option value="0">Inactiva</option>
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
    const c = JSON.parse(btn.getAttribute('data-carrera'));
    document.getElementById('edit_id').value = c.id;
    document.getElementById('edit_nombre').value = c.nombre;
    document.getElementById('edit_descripcion').value = c.descripcion || '';
    document.getElementById('edit_estado').value = String(c.estado ?? 1);
  });

  document.querySelectorAll('.form-delete').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Eliminar carrera?', text: 'Esta acción no se puede deshacer.' });
      if (ok) form.submit();
    });
  });
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
