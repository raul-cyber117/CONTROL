<?php
$user = current_user();
$nombre = trim(($user['nombre'] ?? '') . ' ' . ($user['apellido'] ?? ''));
$rol = $user['rol'] ?? '';
$foto = $user['foto'] ?? null;
?>

<nav class="navbar navbar-expand-lg bg-body border-bottom app-navbar">
    <div class="container-fluid">
        <button class="btn btn-outline-secondary d-lg-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
            <i class="fa-solid fa-bars"></i>
        </button>

        <span class="navbar-brand d-lg-none fw-bold"><?= e(APP_NAME) ?></span>

        <div class="ms-auto d-flex align-items-center gap-2">
            <button id="toggleThemeBtn" class="btn btn-outline-primary" type="button" title="Modo oscuro">
                <i class="fa-solid fa-moon"></i>
            </button>

            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <?php if ($foto): ?>
                        <img class="rounded-circle" src="<?= e(PROFILE_UPLOAD_URL . $foto) ?>" alt="Perfil" width="28" height="28">
                    <?php else: ?>
                        <span class="avatar-placeholder"><i class="fa-solid fa-user"></i></span>
                    <?php endif; ?>
                    <span class="d-none d-sm-inline"><?= e($nombre !== '' ? $nombre : 'Usuario') ?></span>
                    <span class="badge text-bg-secondary text-uppercase"><?= e($rol) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="<?= BASE_URL ?>pages/perfil.php"><i class="fa-solid fa-id-badge me-2"></i>Mi perfil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Salir</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
