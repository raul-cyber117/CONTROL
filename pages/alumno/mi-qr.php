<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
require_roles([ROLE_ALUMNO]);

require_once __DIR__ . '/../../models/AlumnoModel.php';
require_once __DIR__ . '/../../models/QrModel.php';

$user = current_user();
$al = AlumnoModel::findByUserId((int)$user['id']);
$idAlumno = (int)($al['id_alumno'] ?? 0);

$codigo = $idAlumno ? QrModel::ensureForAlumno($idAlumno) : '';

$pageTitle = 'Mi QR';
include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0">Mi código QR</h4>
        <div class="text-muted small">Muestra este QR para registrar tu asistencia</div>
    </div>
</div>

<?php if (!$idAlumno): ?>
    <div class="alert alert-warning">Tu usuario no está vinculado como alumno.</div>
<?php else: ?>
    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="card p-3 text-center">
                <div class="mx-auto p-3 bg-white rounded-4 d-inline-block" id="myQrBox" data-qr-text="<?= e($codigo) ?>" data-qr-size="260"></div>
                <div class="mt-3 d-flex gap-2 justify-content-center">
                    <button class="btn btn-outline-secondary" type="button" data-qr-download="myQrBox" data-qr-filename="MI_QR_ALUMNO_<?= (int)$idAlumno ?>.png">
                        <i class="fa-solid fa-download me-2"></i>Descargar
                    </button>
                    <a class="btn btn-outline-primary" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear</a>
                </div>
                <div class="small text-muted mt-2">Si cambias de teléfono, no necesitas regenerar; el QR sigue funcionando.</div>
            </div>
        </div>
        <div class="col-12 col-lg-7">
            <div class="card p-3">
                <h5 class="mb-2">Recomendaciones</h5>
                <ul class="mb-0">
                    <li>Sube el brillo del teléfono antes de mostrar el QR.</li>
                    <li>Evita reflejos directos en la pantalla.</li>
                    <li>No compartas tu QR con otros alumnos.</li>
                </ul>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
