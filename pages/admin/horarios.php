<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/HorarioModel.php';
require_once __DIR__ . '/../../models/ClaseModel.php';

$clases = ClaseModel::listAll();
$dias = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'CSRF inválido.']);
        redirect('pages/admin/horarios.php');
    }
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'create') {
            HorarioModel::create($_POST);
            flash_set('swal', ['icon' => 'success', 'title' => 'Creado', 'text' => 'Horario creado.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'update') {
            HorarioModel::update((int)($_POST['id'] ?? 0), $_POST);
            flash_set('swal', ['icon' => 'success', 'title' => 'Actualizado', 'text' => 'Horario actualizado.', 'timer' => 1500, 'showConfirmButton' => false]);
        } elseif ($action === 'delete') {
            HorarioModel::delete((int)($_POST['id'] ?? 0));
            flash_set('swal', ['icon' => 'success', 'title' => 'Eliminado', 'text' => 'Horario eliminado.', 'timer' => 1500, 'showConfirmButton' => false]);
        }
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }
    redirect('pages/admin/horarios.php');
}

$horarios = HorarioModel::listAll();

function clase_label(array $c): string
{
    $label = trim(($c['grado'] ?? '') . ' ' . ($c['seccion'] ?? ''));
    $carrera = trim((string)($c['carrera'] ?? ''));
    if ($carrera !== '') {
        $label .= ' - ' . $carrera;
    }
    return $label;
}

$pageTitle = 'Horarios';
include __DIR__ . '/../../includes/header.php';
?>

<div class="page-sticky-bar mb-3">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
            <h4 class="mb-0">Horarios</h4>
            <div class="text-muted small">Gestión de entradas y salidas por clase y día</div>
        </div>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreate"><i class="fa-solid fa-plus me-2"></i>Nuevo horario</button>
    </div>

    <ul class="nav nav-pills mt-2 flex-nowrap overflow-auto" id="horariosClaseNav" style="white-space: nowrap;">
        <?php foreach ($clases as $idx => $c): ?>
            <?php $label = clase_label($c); ?>
            <li class="nav-item">
                <button
                    class="nav-link <?= $idx === 0 ? 'active' : '' ?>"
                    type="button"
                    data-clase-id="<?= (int)$c['id'] ?>"
                    data-clase-label="<?= e($label) ?>">
                    <?= e($label) ?>
                </button>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table id="horariosTable" class="table table-striped datatable">
            <thead>
            <tr>
                <th>ID</th>
                <th>Clase</th>
                <th>Día</th>
                <th>Entrada</th>
                <th>Salida</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($horarios as $h): ?>
                <tr>
                    <td><?= (int)$h['id'] ?></td>
                    <td><?= e($h['grado'] . ' ' . $h['seccion'] . ($h['carrera'] ? (' - ' . $h['carrera']) : '')) ?></td>
                    <td><?= e($h['dia']) ?></td>
                    <td><?= e($h['hora_entrada']) ?></td>
                    <td><?= e($h['hora_salida']) ?></td>
                    <td class="text-nowrap">
                        <button class="btn btn-sm btn-outline-primary btn-edit" data-horario='<?= e(json_encode($h, JSON_UNESCAPED_UNICODE)) ?>' data-bs-toggle="modal" data-bs-target="#modalEdit"><i class="fa-solid fa-pen-to-square"></i></button>
                        <form class="d-inline form-delete" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int)$h['id'] ?>">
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
                <h5 class="modal-title">Nuevo horario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Clase</label>
                            <select class="form-select" name="id_clase" id="create_id_clase" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($clases as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= e($c['grado'] . ' ' . $c['seccion'] . ($c['carrera'] ? (' - ' . $c['carrera']) : '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Día</label>
                            <select class="form-select" name="dia" required>
                                <?php foreach ($dias as $d): ?>
                                    <option value="<?= e($d) ?>"><?= e($d) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Entrada</label>
                            <input class="form-control" type="time" name="hora_entrada" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Salida</label>
                            <input class="form-control" type="time" name="hora_salida" required>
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
                <h5 class="modal-title">Editar horario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Clase</label>
                            <select class="form-select" name="id_clase" id="edit_id_clase" required>
                                <?php foreach ($clases as $c): ?>
                                    <option value="<?= (int)$c['id'] ?>"><?= e($c['grado'] . ' ' . $c['seccion'] . ($c['carrera'] ? (' - ' . $c['carrera']) : '')) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Día</label>
                            <select class="form-select" name="dia" id="edit_dia" required>
                                <?php foreach ($dias as $d): ?>
                                    <option value="<?= e($d) ?>"><?= e($d) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Entrada</label>
                            <input class="form-control" type="time" name="hora_entrada" id="edit_entrada" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Salida</label>
                            <input class="form-control" type="time" name="hora_salida" id="edit_salida" required>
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
  (() => {
    const storageKey = "control_horarios_clase";
    const nav = document.getElementById("horariosClaseNav");
    if (!nav) return;
    const createSelect = document.getElementById("create_id_clase");
    let claseColHidden = false;

    function setActive(btn) {
      nav.querySelectorAll("button.nav-link").forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");
    }

    function getTable() {
      if (typeof $ === "undefined" || !$.fn || !$.fn.DataTable) return null;
      const $table = $("#horariosTable");
      if (!$.fn.DataTable.isDataTable($table)) return null;
      return $table.DataTable();
    }

    function applyFilter(btn) {
      if (!btn) return;
      const id = btn.getAttribute("data-clase-id") || "";
      const label = btn.getAttribute("data-clase-label") || "";
      setActive(btn);

      try {
        localStorage.setItem(storageKey, String(id));
      } catch (err) {}

      if (createSelect && id) {
        createSelect.value = String(id);
      }

      const dt = getTable();
      if (!dt) return;

      try {
        dt.column(1).search(label, { exact: true }).draw();
      } catch (e) {
        const esc = ($.fn.dataTable && $.fn.dataTable.util && $.fn.dataTable.util.escapeRegex)
          ? $.fn.dataTable.util.escapeRegex(label)
          : label.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
        dt.column(1).search("^" + esc + "$", true, false).draw();
      }

      try {
        dt.page("first").draw("page");
      } catch (err) {}

      if (!claseColHidden) {
        try {
          dt.column(1).visible(false);
          claseColHidden = true;
        } catch (err) {}
      }
    }

    nav.addEventListener("click", (e) => {
      const btn = e.target.closest("button[data-clase-id]");
      if (!btn) return;
      applyFilter(btn);
    });

    window.addEventListener("load", () => {
      let saved = null;
      try {
        saved = localStorage.getItem(storageKey);
      } catch (err) {}

      const btnSaved = saved ? nav.querySelector(`button[data-clase-id="${saved}"]`) : null;
      const btnDefault = nav.querySelector("button[data-clase-id]");
      applyFilter(btnSaved || btnDefault);
    });
  })();

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-edit');
    if (!btn) return;
    const h = JSON.parse(btn.getAttribute('data-horario'));
    document.getElementById('edit_id').value = h.id;
    document.getElementById('edit_id_clase').value = h.id_clase;
    document.getElementById('edit_dia').value = h.dia;
    document.getElementById('edit_entrada').value = h.hora_entrada;
    document.getElementById('edit_salida').value = h.hora_salida;
  });

  document.querySelectorAll('.form-delete').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Eliminar horario?', text: 'Esta acción no se puede deshacer.' });
      if (ok) form.submit();
    });
  });
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
