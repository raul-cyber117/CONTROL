<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/UserModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'CSRF inválido.']);
        redirect('pages/admin/usuarios.php');
    }

    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create_admin') {
            UserModel::create([
                'nombre' => $_POST['nombre'] ?? '',
                'apellido' => $_POST['apellido'] ?? '',
                'usuario' => $_POST['usuario'] ?? '',
                'password' => $_POST['password'] ?? '',
                'rol' => ROLE_ADMIN,
                'estado' => 1,
            ]);
            flash_set('swal', ['icon' => 'success', 'title' => 'Creado', 'text' => 'Administrador creado.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'update_user') {
            $id = (int)($_POST['id'] ?? 0);
            UserModel::update($id, [
                'nombre' => $_POST['nombre'] ?? '',
                'apellido' => $_POST['apellido'] ?? '',
                'usuario' => $_POST['usuario'] ?? '',
                'rol' => $_POST['rol'] ?? ROLE_ADMIN,
                'estado' => (int)($_POST['estado'] ?? 1),
                'password' => $_POST['password'] ?? '',
            ]);
            flash_set('swal', ['icon' => 'success', 'title' => 'Actualizado', 'text' => 'Usuario actualizado.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'deactivate_user') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id === (int)current_user()['id']) {
                throw new RuntimeException('No puedes desactivar tu propio usuario.');
            }
            UserModel::deactivate($id);
            flash_set('swal', ['icon' => 'success', 'title' => 'Listo', 'text' => 'Usuario desactivado.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'delete_user') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id === (int)current_user()['id']) {
                throw new RuntimeException('No puedes eliminar tu propio usuario.');
            }
            UserModel::delete($id);
            flash_set('swal', ['icon' => 'success', 'title' => 'Eliminado', 'text' => 'Usuario eliminado definitivamente.', 'timer' => 1500, 'showConfirmButton' => false]);
        }
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }

    redirect('pages/admin/usuarios.php');
}

$users = UserModel::listAll();
$admins = array_values(array_filter($users, fn($u) => ($u['rol'] ?? '') === ROLE_ADMIN));
$profesores = array_values(array_filter($users, fn($u) => ($u['rol'] ?? '') === ROLE_PROFESOR));
$alumnos = array_values(array_filter($users, fn($u) => ($u['rol'] ?? '') === ROLE_ALUMNO));
$pageTitle = 'Usuarios';
include __DIR__ . '/../../includes/header.php';
?>

<div class="page-sticky-bar mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="mb-0">Usuarios</h4>
            <div class="text-muted small">Administra cuentas del sistema</div>
        </div>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/alumnos.php"><i class="fa-solid fa-user-graduate me-2"></i>Crear alumno</a>
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/profesores.php"><i class="fa-solid fa-chalkboard-user me-2"></i>Crear profesor</a>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateAdmin"><i class="fa-solid fa-user-plus me-2"></i>Nuevo admin</button>
        </div>
    </div>

    <ul class="nav nav-pills mt-2" id="usersRoleTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-profesores" data-bs-toggle="pill" data-bs-target="#pane-profesores" type="button" role="tab" aria-controls="pane-profesores" aria-selected="true">
                Profesores <span class="badge text-bg-secondary ms-2"><?= count($profesores) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-alumnos" data-bs-toggle="pill" data-bs-target="#pane-alumnos" type="button" role="tab" aria-controls="pane-alumnos" aria-selected="false">
                Alumnos <span class="badge text-bg-secondary ms-2"><?= count($alumnos) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-admins" data-bs-toggle="pill" data-bs-target="#pane-admins" type="button" role="tab" aria-controls="pane-admins" aria-selected="false">
                Admins <span class="badge text-bg-secondary ms-2"><?= count($admins) ?></span>
            </button>
        </li>
    </ul>
</div>

<?php
function render_users_table(array $rows): void
{
    ?>
    <div class="table-responsive">
        <table class="table table-striped datatable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Creado</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= e($u['nombre'] . ' ' . $u['apellido']) ?></td>
                    <td><?= e($u['usuario']) ?></td>
                    <td><span class="badge text-bg-secondary text-uppercase"><?= e($u['rol']) ?></span></td>
                    <td>
                        <?php if ((int)$u['estado'] === 1): ?>
                            <span class="badge text-bg-success">Activo</span>
                        <?php else: ?>
                            <span class="badge text-bg-danger">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td><?= e($u['fecha_creacion']) ?></td>
                    <td class="text-nowrap">
                        <button
                            class="btn btn-sm btn-outline-primary btn-edit-user"
                            data-user='<?= e(json_encode($u, JSON_UNESCAPED_UNICODE)) ?>'
                            data-bs-toggle="modal" data-bs-target="#modalEditUser">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <form class="d-inline form-deactivate" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="deactivate_user">
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Desactivar">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                        <form class="d-inline form-delete" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete_user">
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <button class="btn btn-sm btn-danger" type="submit" title="Eliminar definitivo">
                                <i class="fa-solid fa-skull-crossbones"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}
?>

<div class="tab-content" id="usersRoleTabsContent">
    <div class="tab-pane fade show active" id="pane-profesores" role="tabpanel" aria-labelledby="tab-profesores" tabindex="0">
        <div class="card p-3">
            <?php render_users_table($profesores); ?>
        </div>
    </div>

    <div class="tab-pane fade" id="pane-alumnos" role="tabpanel" aria-labelledby="tab-alumnos" tabindex="0">
        <div class="card p-3">
            <?php render_users_table($alumnos); ?>
        </div>
    </div>

    <div class="tab-pane fade" id="pane-admins" role="tabpanel" aria-labelledby="tab-admins" tabindex="0">
        <div class="card p-3">
            <?php render_users_table($admins); ?>
        </div>
    </div>
</div>

<script>
  document.querySelectorAll('button[data-bs-toggle="pill"]').forEach((el) => {
    el.addEventListener('shown.bs.tab', () => {
      try {
        if (typeof DataTable !== 'undefined' && DataTable.tables) {
          DataTable.tables({ visible: true, api: true }).columns.adjust();
        } else if (typeof $ !== 'undefined' && $.fn && $.fn.dataTable && $.fn.dataTable.tables) {
          $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        }
      } catch (e) {}

      // Evitar que quede "a mitad" de scroll al cambiar de apartado
      try {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      } catch (e) {}
    });
  });
</script>

<!-- Modal: Crear Admin -->
<div class="modal fade" id="modalCreateAdmin" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo administrador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create_admin">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" name="nombre" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Apellido</label>
                            <input class="form-control" name="apellido" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Usuario</label>
                            <input class="form-control" name="usuario" required maxlength="15">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input class="form-control" type="password" name="password" required maxlength="15">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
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

<!-- Modal: Editar Usuario -->
<div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update_user">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" name="nombre" id="edit_nombre" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Apellido</label>
                            <input class="form-control" name="apellido" id="edit_apellido" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Usuario</label>
                            <input class="form-control" name="usuario" id="edit_usuario" required maxlength="15">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Rol</label>
                            <select class="form-select" name="rol" id="edit_rol" required>
                                <option value="admin">admin</option>
                                <option value="profesor">profesor</option>
                                <option value="alumno">alumno</option>
                            </select>
                            <div class="form-text">Si cambias el rol a alumno/profesor, asegúrate de crear el registro en su módulo.</div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado" id="edit_estado" required>
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Nueva contraseña (opcional)</label>
                            <div class="input-group">
                                <input class="form-control" type="password" name="password" placeholder="Dejar en blanco para mantener" maxlength="15">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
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
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-edit-user');
    if (btn) {
      const u = JSON.parse(btn.getAttribute('data-user'));
      document.getElementById('edit_id').value = u.id;
      document.getElementById('edit_nombre').value = u.nombre;
      document.getElementById('edit_apellido').value = u.apellido;
      document.getElementById('edit_usuario').value = u.usuario;
      document.getElementById('edit_rol').value = u.rol;
      document.getElementById('edit_estado').value = u.estado;
    }
  });

  document.querySelectorAll('.form-deactivate').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Desactivar usuario?', text: 'El usuario no podrá iniciar sesión.' });
      if (ok) form.submit();
    });
  });

  document.querySelectorAll('.form-delete').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Eliminar definitivo?', text: 'Se eliminarán datos relacionados (alumno/profesor/asistencias).', confirmText: 'Sí, eliminar' });
      if (ok) form.submit();
    });
  });
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
