<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/helpers.php';
require_auth();

$pageTitle = 'Escanear QR';
include __DIR__ . '/../includes/header.php';
?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h4 class="mb-0"><i class="fa-solid fa-camera me-2"></i>Registro de asistencia (QR)</h4>
        <div class="text-muted small">Escanea el código QR del alumno para registrar asistencia</div>
    </div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card p-3">
            <div id="qr-reader" style="width:100%"></div>
            <div class="small text-muted mt-2">
                Recomendación: usa el navegador Chrome y concede permisos de cámara.
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="card p-3">
            <h5 class="mb-2">Indicaciones</h5>
            <ul class="mb-0">
                <li>El alumno muestra su QR desde el teléfono.</li>
                <li>Al detectar el código, se registra automáticamente como <b>Presente</b>.</li>
                <li>No permite doble registro el mismo día.</li>
            </ul>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

