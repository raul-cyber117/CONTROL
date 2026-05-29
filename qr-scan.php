<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/helpers.php';
$pageTitle = 'Escaneo QR - ' . APP_NAME;
?>
<!doctype html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/app.css?v=<?= (@filemtime(__DIR__ . '/assets/css/app.css') ?: 0) ?>" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/dark.css?v=<?= (@filemtime(__DIR__ . '/assets/css/dark.css') ?: 0) ?>" rel="stylesheet">
</head>
<body>
<div id="appLoader" class="app-loader d-none">
    <div class="spinner-border text-primary" role="status" aria-label="Cargando"></div>
</div>

<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <h3 class="mb-0"><i class="fa-solid fa-camera me-2"></i>Registro de asistencia (QR)</h3>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>index.php"><i class="fa-solid fa-house me-2"></i>Inicio</a>
            <button id="toggleThemeBtn" class="btn btn-outline-primary" type="button"><i class="fa-solid fa-moon"></i></button>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/app.js?v=<?= (@filemtime(__DIR__ . '/assets/js/app.js') ?: 0) ?>"></script>
<script src="<?= BASE_URL ?>assets/js/qr-scan.js?v=<?= (@filemtime(__DIR__ . '/assets/js/qr-scan.js') ?: 0) ?>"></script>
</body>
</html>
