<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/controllers/AuthController.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Sesión inválida', 'text' => 'Actualiza la página e intenta de nuevo.']);
        redirect('login.php');
    }

    $usuario = (string)($_POST['usuario'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    $res = AuthController::login($usuario, $password);
    if ($res['ok']) {
        flash_set('swal', ['icon' => 'success', 'title' => 'Bienvenido', 'text' => 'Acceso concedido', 'timer' => 1600, 'showConfirmButton' => false]);
        redirect('dashboard.php');
    }
    flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $res['message'] ?? 'No se pudo iniciar sesión.']);
    redirect('login.php');
}

$pageTitle = 'Iniciar sesión - ' . APP_NAME;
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
<body class="d-flex align-items-center" style="min-height:100vh;">
<div id="appLoader" class="app-loader d-none">
    <div class="spinner-border text-primary" role="status" aria-label="Cargando"></div>
</div>
<div class="container">
    <div class="row justify-content-center g-3">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card p-4">
                <div class="text-center mb-3">
                    <div class="stat-icon mx-auto mb-2"><i class="fa-solid fa-qrcode"></i></div>
                    <h3 class="mb-0">CONTROL</h3>
                    <div class="text-muted">Asistencias con QR</div>
                </div>

                <div class="d-flex justify-content-end mb-2">
                    <button id="toggleThemeBtn" class="btn btn-outline-primary btn-sm" type="button" title="Modo oscuro">
                        <i class="fa-solid fa-moon"></i>
                    </button>
                </div>

                <form method="POST" autocomplete="off">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input class="form-control" name="usuario" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <div class="input-group">
                            <input class="form-control" type="password" name="password" id="login_password" required>
                            <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Entrar
                    </button>
                </form>
            </div>
        </div>

        <div class="col-12 col-md-8 col-lg-6">
            <div class="card p-4">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                    <div>
                        <h5 class="mb-0"><i class="fa-solid fa-camera me-2"></i>Escanear QR</h5>
                        <div class="text-muted small">Registro de asistencia</div>
                    </div>
                    <a class="btn btn-outline-secondary btn-sm" href="<?= BASE_URL ?>qr-scan.php" title="Abrir en pantalla completa">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                </div>

                <div id="qr-reader" style="width:100%"></div>

                <div class="small text-muted mt-2">
                    Recomendación: usa el navegador Chrome y concede permisos de cámara.
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script src="<?= BASE_URL ?>assets/js/app.js?v=<?= (@filemtime(__DIR__ . '/assets/js/app.js') ?: 0) ?>"></script>
<script src="<?= BASE_URL ?>assets/js/qr-scan.js?v=<?= (@filemtime(__DIR__ . '/assets/js/qr-scan.js') ?: 0) ?>"></script>
<?php
$flashSwal = flash_get('swal');
if ($flashSwal):
?>
<script>
  Swal.fire(<?= json_encode($flashSwal, JSON_UNESCAPED_UNICODE) ?>);
</script>
<?php endif; ?>
</body>
</html>
