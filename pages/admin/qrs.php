<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ADMIN]);

require_once __DIR__ . '/../../models/QrModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'CSRF inválido.']);
        redirect('pages/admin/qrs.php');
    }
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'regenerate') {
            $idAlumno = (int)($_POST['id_alumno'] ?? 0);
            QrModel::regenerate($idAlumno);
            flash_set('swal', ['icon' => 'success', 'title' => 'Regenerado', 'text' => 'QR actualizado.', 'timer' => 1500, 'showConfirmButton' => false]);
        }
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }
    redirect('pages/admin/qrs.php');
}

$rows = QrModel::listAll();
$pageTitle = 'QR Alumnos';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Códigos QR</h4>
        <div class="text-muted small">Visualiza, descarga y regenera QR por alumno</div>
    </div>
    <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-striped datatable">
            <thead>
            <tr>
                <th>ID Alumno</th>
                <th>Alumno</th>
                <th>Clase</th>
                <th>QR</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <?php
                $idAlumno = (int)$r['id_alumno'];
                $codigo = $r['codigo'] ?: '';
                $boxId = 'qrbox-' . $idAlumno;
                ?>
                <tr id="alumno-<?= $idAlumno ?>">
                    <td><?= $idAlumno ?></td>
                    <td><?= e($r['nombre'] . ' ' . $r['apellido']) ?></td>
                    <td><?= e($r['grado'] . ' ' . $r['seccion'] . ($r['carrera'] ? (' - ' . $r['carrera']) : '')) ?></td>
                    <td>
                        <?php if ($codigo): ?>
                            <div id="<?= e($boxId) ?>" class="p-2 bg-white rounded-3 d-inline-block" data-qr-text="<?= e($codigo) ?>" data-qr-size="120"></div>
                        <?php else: ?>
                            <span class="badge text-bg-warning">Sin QR</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <?php if ($codigo): ?>
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-qr-download="<?= e($boxId) ?>" data-qr-filename="QR_ALUMNO_<?= $idAlumno ?>.png" title="Descargar">
                                <i class="fa-solid fa-download"></i>
                            </button>
                        <?php endif; ?>
                        <form class="d-inline form-regenerate" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="regenerate">
                            <input type="hidden" name="id_alumno" value="<?= $idAlumno ?>">
                            <button class="btn btn-sm btn-outline-primary" type="submit" title="Regenerar">
                                <i class="fa-solid fa-rotate"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="small text-muted mt-2">El texto QR contiene: <code>ALU|ID|TOKEN</code>.</div>
</div>

<script>
  document.querySelectorAll('.form-regenerate').forEach((form) => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const ok = await window.App.confirm({ title: '¿Regenerar QR?', text: 'El QR anterior dejará de ser válido.' });
      if (ok) form.submit();
    });
  });
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
