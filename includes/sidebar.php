<?php
// Sidebar responsive (Bootstrap offcanvas en mobile)
$user = current_user();
$rol = $user['rol'] ?? '';
$path = basename($_SERVER['SCRIPT_NAME'] ?? '');

function nav_active(string $file, string $path): string
{
    return $file === $path ? 'active' : '';
}
?>

<!-- Sidebar desktop -->
<aside class="app-sidebar d-none d-lg-flex">
    <div class="sidebar-brand">
        <a class="text-decoration-none text-white fw-bold" href="<?= BASE_URL ?>dashboard.php">
            <i class="fa-solid fa-qrcode me-2"></i><?= e(APP_NAME) ?>
        </a>
    </div>
    <nav class="sidebar-nav">
        <a class="sidebar-link <?= nav_active('dashboard.php', $path) ?>" href="<?= BASE_URL ?>dashboard.php">
            <i class="fa-solid fa-gauge me-2"></i>Dashboard
        </a>

        <?php if ($rol === ROLE_ADMIN): ?>
            <div class="sidebar-section">Administración</div>
            <a class="sidebar-link <?= nav_active('usuarios.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/usuarios.php">
                <i class="fa-solid fa-users me-2"></i>Usuarios
            </a>
            <a class="sidebar-link <?= nav_active('alumnos.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/alumnos.php">
                <i class="fa-solid fa-user-graduate me-2"></i>Alumnos
            </a>
            <a class="sidebar-link <?= nav_active('profesores.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/profesores.php">
                <i class="fa-solid fa-chalkboard-user me-2"></i>Profesores
            </a>
            <a class="sidebar-link <?= nav_active('clases.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/clases.php">
                <i class="fa-solid fa-layer-group me-2"></i>Clases
            </a>
            <a class="sidebar-link <?= nav_active('carreras.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/carreras.php">
                <i class="fa-solid fa-graduation-cap me-2"></i>Carreras
            </a>
            <a class="sidebar-link <?= nav_active('cursos.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/cursos.php">
                <i class="fa-solid fa-book me-2"></i>Cursos
            </a>
            <a class="sidebar-link <?= nav_active('asignaciones.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/asignaciones.php">
                <i class="fa-solid fa-diagram-project me-2"></i>Asignaciones
            </a>
            <a class="sidebar-link <?= nav_active('horarios.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/horarios.php">
                <i class="fa-solid fa-clock me-2"></i>Horarios
            </a>
            <a class="sidebar-link <?= nav_active('asistencias.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/asistencias.php">
                <i class="fa-solid fa-clipboard-check me-2"></i>Asistencias
            </a>
            <a class="sidebar-link <?= nav_active('qrs.php', $path) ?>" href="<?= BASE_URL ?>pages/admin/qrs.php">
                <i class="fa-solid fa-qrcode me-2"></i>QR Alumnos
            </a>
        <?php endif; ?>

        <?php if ($rol === ROLE_PROFESOR): ?>
            <div class="sidebar-section">Profesor</div>
            <a class="sidebar-link <?= nav_active('mis-clases.php', $path) ?>" href="<?= BASE_URL ?>pages/profesor/mis-clases.php">
                <i class="fa-solid fa-school me-2"></i>Mis clases
            </a>
            <a class="sidebar-link <?= nav_active('asistencias.php', $path) ?>" href="<?= BASE_URL ?>pages/profesor/asistencias.php">
                <i class="fa-solid fa-clipboard-check me-2"></i>Asistencias
            </a>
            <a class="sidebar-link <?= nav_active('horarios.php', $path) ?>" href="<?= BASE_URL ?>pages/profesor/horarios.php">
                <i class="fa-solid fa-clock me-2"></i>Horarios
            </a>
        <?php endif; ?>

        <?php if ($rol === ROLE_ALUMNO): ?>
            <div class="sidebar-section">Alumno</div>
            <a class="sidebar-link <?= nav_active('mi-qr.php', $path) ?>" href="<?= BASE_URL ?>pages/alumno/mi-qr.php">
                <i class="fa-solid fa-qrcode me-2"></i>Mi QR
            </a>
            <a class="sidebar-link <?= nav_active('mis-asistencias.php', $path) ?>" href="<?= BASE_URL ?>pages/alumno/mis-asistencias.php">
                <i class="fa-solid fa-clipboard-check me-2"></i>Mis asistencias
            </a>
            <a class="sidebar-link <?= nav_active('horarios.php', $path) ?>" href="<?= BASE_URL ?>pages/alumno/horarios.php">
                <i class="fa-solid fa-clock me-2"></i>Horarios
            </a>
        <?php endif; ?>

        <div class="sidebar-section">Acceso</div>
        <a class="sidebar-link <?= nav_active('qr-scan.php', $path) ?>" href="<?= BASE_URL ?>pages/qr-scan.php">
            <i class="fa-solid fa-camera me-2"></i>Escanear QR
        </a>
        <a class="sidebar-link" href="<?= BASE_URL ?>logout.php">
            <i class="fa-solid fa-right-from-bracket me-2"></i>Salir
        </a>
    </nav>
</aside>

<!-- Sidebar mobile (Offcanvas) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="mobileSidebarLabel"><?= e(APP_NAME) ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-grid gap-2">
            <a class="btn btn-outline-primary" href="<?= BASE_URL ?>dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
            <?php if ($rol === ROLE_ADMIN): ?>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/usuarios.php"><i class="fa-solid fa-users me-2"></i>Usuarios</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/alumnos.php"><i class="fa-solid fa-user-graduate me-2"></i>Alumnos</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/profesores.php"><i class="fa-solid fa-chalkboard-user me-2"></i>Profesores</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/carreras.php"><i class="fa-solid fa-graduation-cap me-2"></i>Carreras</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/asistencias.php"><i class="fa-solid fa-clipboard-check me-2"></i>Asistencias</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/qrs.php"><i class="fa-solid fa-qrcode me-2"></i>QR Alumnos</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/admin/asignaciones.php"><i class="fa-solid fa-diagram-project me-2"></i>Asignaciones</a>
            <?php elseif ($rol === ROLE_PROFESOR): ?>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/profesor/mis-clases.php"><i class="fa-solid fa-school me-2"></i>Mis clases</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/profesor/asistencias.php"><i class="fa-solid fa-clipboard-check me-2"></i>Asistencias</a>
            <?php elseif ($rol === ROLE_ALUMNO): ?>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/alumno/mi-qr.php"><i class="fa-solid fa-qrcode me-2"></i>Mi QR</a>
                <a class="btn btn-outline-secondary" href="<?= BASE_URL ?>pages/alumno/mis-asistencias.php"><i class="fa-solid fa-clipboard-check me-2"></i>Mis asistencias</a>
            <?php endif; ?>
            <a class="btn btn-outline-success" href="<?= BASE_URL ?>pages/qr-scan.php"><i class="fa-solid fa-camera me-2"></i>Escanear QR</a>
            <a class="btn btn-danger" href="<?= BASE_URL ?>logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Salir</a>
        </div>
    </div>
</div>
