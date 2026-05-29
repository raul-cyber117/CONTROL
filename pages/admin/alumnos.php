<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/AlumnoModel.php';
require_once __DIR__ . '/../../models/ClaseModel.php';
require_once __DIR__ . '/../../models/UserModel.php';
require_once __DIR__ . '/../../models/QrModel.php';

$clases = ClaseModel::listAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'CSRF inválido.']);
        redirect('pages/admin/alumnos.php');
    }

    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create') {
            $idClase = (int)($_POST['id_clase'] ?? 0);
            if ($idClase <= 0) {
                throw new RuntimeException('Selecciona una clase.');
            }

            AlumnoModel::createWithUser([
                'nombre' => $_POST['nombre'] ?? '',
                'apellido' => $_POST['apellido'] ?? '',
                'usuario' => $_POST['usuario'] ?? '',
                'password' => $_POST['password'] ?? '',
                'estado' => 1,
            ], $idClase);

            flash_set('swal', ['icon' => 'success', 'title' => 'Creado', 'text' => 'Alumno creado con QR.', 'timer' => 1600, 'showConfirmButton' => false]);
        } elseif ($action === 'update') {
            $idAlumno = (int)($_POST['id_alumno'] ?? 0);
            $idClase = (int)($_POST['id_clase'] ?? 0);
            AlumnoModel::updateAlumno($idAlumno, [
                'nombre' => $_POST['nombre'] ?? '',
                'apellido' => $_POST['apellido'] ?? '',
                'usuario' => $_POST['usuario'] ?? '',
                'password' => $_POST['password'] ?? '',
                'estado' => (int)($_POST['estado'] ?? 1),
            ], $idClase);

            // Asegura QR existente si no hubiera
            QrModel::ensureForAlumno($idAlumno);

            flash_set('swal', ['icon' => 'success', 'title' => 'Actualizado', 'text' => 'Alumno actualizado.', 'timer' => 1600, 'showConfirmButton' => false]);
        } elseif ($action === 'deactivate') {
            $idUsuario = (int)($_POST['id_usuario'] ?? 0);
            UserModel::deactivate($idUsuario);
            flash_set('swal', ['icon' => 'success', 'title' => 'Listo', 'text' => 'Alumno desactivado.', 'timer' => 1600, 'showConfirmButton' => false]);
        }
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }

    redirect('pages/admin/alumnos.php');
}

$alumnos = AlumnoModel::listAll();
$pageTitle = 'Alumnos';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Alumnos</h4>
        <div class="text-muted small">Crear y gestionar alumnos (incluye QR automático)</div>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate"><i class="fa-solid fa-user-plus me-2"></i>Nuevo alumno</button>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-striped datatable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Usuario</th>
                <th>Clase</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($alumnos as $a): ?>
                <tr>
                    <td><?= (int)$a['id_alumno'] ?></td>
                    <td><?= e($a['nombre'] . ' ' . $a['apellido']) ?></td>
                    <td><?= e($a['usuario']) ?></td>
                    <td><?= e($a['grado'] . ' ' . $a['seccion'] . ($a['carrera'] ? (' - ' . $a['carrera']) : '')) ?></td>
                    <td>
                        <?php if ((int)$a['estado'] === 1): ?>
                            <span class="badge text-bg-success">Activo</span>
                        <?php else: ?>
                            <span class="badge text-bg-danger">Inactivo</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary btn-edit" data-alumno='<?= e(json_encode($a, JSON_UNESCAPED_UNICODE)) ?>' data-bs-toggle="modal" data-bs-target="#modalEdit">
                            <i class="fa-solid fa-pen-to-square"></i>
                        </button>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/qrs.php#alumno-<?= (int)$a['id_alumno'] ?>" title="Ver QR">
                            <i class="fa-solid fa-qrcode"></i>
                        </a>
                        <form class="d-inline form-deactivate" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="deactivate">
                            <input type="hidden" name="id_usuario" value="<?= (int)$a['id_usuario'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Desactivar">
                                <i class="fa-solid fa-trash"></i>
                            </button>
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Nuevo alumno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" name="nombre" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Apellido</label>
                            <input class="form-control" name="apellido" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Usuario</label>
                            <input class="form-control" name="usuario" required maxlength="15">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Contraseña</label>
                            <div class="input-group">
                                <input class="form-control" type="password" name="password" required maxlength="15">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Clase</label>
                            <select class="form-select" name="id_clase" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($clases as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= e($c['grado'] . ' ' . $c['seccion'] . ($c['carrera'] ? (' - ' . $c['carrera']) : '')) ?></option>
                                <?php endforeach; ?>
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar alumno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id_alumno" id="edit_id_alumno">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" name="nombre" id="edit_nombre" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Apellido</label>
                            <input class="form-control" name="apellido" id="edit_apellido" required maxlength="30" data-letters-only pattern="[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]+" title="Solo letras (máx. 30)">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Usuario</label>
                            <input class="form-control" name="usuario" id="edit_usuario" required maxlength="15">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Estado</label>
                            <select class="form-select" name="estado" id="edit_estado" required>
                                <option value="1">Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nueva contraseña (opcional)</label>
                            <div class="input-group">
                                <input class="form-control" type="password" name="password" placeholder="Dejar en blanco para mantener" maxlength="15">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Clase</label>
                            <select class="form-select" name="id_clase" id="edit_id_clase" required>
                                <?php foreach ($clases as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= e($c['grado'] . ' ' . $c['seccion'] . ($c['carrera'] ? (' - ' . $c['carrera']) : '')) ?></option>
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
    const a = JSON.parse(btn.getAttribute('data-alumno'));
    document.getElementById('edit_id_alumno').value = a.id_alumno;
    document.getElementById('edit_nombre').value = a.nombre;
    document.getElementById('edit_apellido').value = a.apellido;
    document.getElementById('edit_usuario').value = a.usuario;
    document.getElementById('edit_estado').value = a.estado;
    document.getElementById('edit_id_clase').value = a.id_clase;
  });

  document.querySelectorAll('.form-deactivate').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Desactivar alumno?', text: 'El alumno no podrá iniciar sesión.' });
      if (ok) form.submit();
    });
  });
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
