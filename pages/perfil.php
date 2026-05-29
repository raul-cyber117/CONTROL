<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/helpers.php';
require_auth();

require_once __DIR__ . '/../models/UserModel.php';

$user = current_user();
$id = (int)$user['id'];
$dbUser = UserModel::findById($id);
if (!$dbUser) {
    http_response_code(404);
    echo "Usuario no encontrado.";
    exit;
}

$isAdmin = ($dbUser['rol'] ?? '') === ROLE_ADMIN;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_validate($token)) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => 'Token CSRF inválido.']);
        redirect('pages/perfil.php');
    }

    $data = [
        'nombre' => $isAdmin ? ($_POST['nombre'] ?? $dbUser['nombre']) : $dbUser['nombre'],
        'apellido' => $isAdmin ? ($_POST['apellido'] ?? $dbUser['apellido']) : $dbUser['apellido'],
        'usuario' => $isAdmin ? ($_POST['usuario'] ?? $dbUser['usuario']) : $dbUser['usuario'],
        'rol' => $dbUser['rol'], // no editable
        'estado' => $dbUser['estado'],
        'password' => $_POST['password'] ?? '',
    ];

    try {
        UserModel::update($id, $data);

        // Foto de perfil (opcional)
        if (!empty($_FILES['foto']['name']) && is_uploaded_file($_FILES['foto']['tmp_name'])) {
            $maxBytes = 2 * 1024 * 1024;
            if ((int)$_FILES['foto']['size'] > $maxBytes) {
                throw new RuntimeException('La foto supera 2MB.');
            }

            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if (!in_array($ext, $allowed, true)) {
                throw new RuntimeException('Formato no permitido. Usa JPG/PNG/WEBP.');
            }

            if (!is_dir(PROFILE_UPLOAD_DIR)) {
                mkdir(PROFILE_UPLOAD_DIR, 0775, true);
            }

            $filename = "u{$id}_" . bin2hex(random_bytes(8)) . "." . $ext;
            $dest = PROFILE_UPLOAD_DIR . '/' . $filename;
            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
                throw new RuntimeException('No se pudo guardar la foto.');
            }

            UserModel::setPhoto($id, $filename);
        }

        // Refrescar sesión
        $fresh = UserModel::findById($id);
        $_SESSION['user']['nombre'] = $fresh['nombre'];
        $_SESSION['user']['apellido'] = $fresh['apellido'];
        $_SESSION['user']['usuario'] = $fresh['usuario'];
        $_SESSION['user']['foto'] = $fresh['foto'] ?? null;

        flash_set('swal', ['icon' => 'success', 'title' => 'Actualizado', 'text' => 'Perfil actualizado correctamente.', 'timer' => 1700, 'showConfirmButton' => false]);
    } catch (Throwable $e) {
        flash_set('swal', ['icon' => 'error', 'title' => 'Error', 'text' => $e->getMessage()]);
    }

    redirect('pages/perfil.php');
}

$pageTitle = 'Mi perfil';
include __DIR__ . '/../includes/header.php';
?>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card p-3">
            <h5 class="mb-3">Foto</h5>
            <?php if (!empty($dbUser['foto'])): ?>
                <img class="img-fluid rounded-4 mb-3" src="<?= e(PROFILE_UPLOAD_URL . $dbUser['foto']) ?>" alt="Perfil">
            <?php else: ?>
                <div class="alert alert-info">Sin foto. Puedes subir una opcional.</div>
            <?php endif; ?>
            <div class="small text-muted">Formatos: JPG/PNG/WEBP. Máx: 2MB.</div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card p-3">
            <h5 class="mb-3">Datos</h5>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <div class="row g-3">
                    <?php if ($isAdmin): ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" name="nombre" required value="<?= e($dbUser['nombre']) ?>">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Apellido</label>
                            <input class="form-control" name="apellido" required value="<?= e($dbUser['apellido']) ?>">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Usuario</label>
                            <input class="form-control" name="usuario" required value="<?= e($dbUser['usuario']) ?>">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nueva contraseña (opcional)</label>
                            <div class="input-group">
                                <input class="form-control" type="password" name="password" placeholder="Dejar en blanco para mantener">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                Tus datos de <b>Nombre</b>, <b>Apellido</b> y <b>Usuario</b> solo pueden ser modificados por un <b>administrador</b>.
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Nueva contraseña (opcional)</label>
                            <div class="input-group">
                                <input class="form-control" type="password" name="password" placeholder="Dejar en blanco para mantener">
                                <button class="btn btn-outline-secondary" type="button" data-password-toggle aria-label="Mostrar contraseña" title="Mostrar contraseña">
                                    <i class="fa-solid fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="col-12">
                        <label class="form-label">Foto de perfil (opcional)</label>
                        <input class="form-control" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                </div>
                <div class="mt-3 d-flex gap-2">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar</button>
                    <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>dashboard.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
