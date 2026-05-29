<?php
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? APP_NAME;
$user = current_user();
$flashSwal = flash_get('swal');
$__appCssV = @filemtime(__DIR__ . '/../assets/css/app.css') ?: 0;
$__darkCssV = @filemtime(__DIR__ . '/../assets/css/dark.css') ?: 0;
?>
<!doctype html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- DataTables (Bootstrap 5) + Buttons -->
    <link href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/3.0.0/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- App styles -->
    <link href="<?= BASE_URL ?>assets/css/app.css?v=<?= $__appCssV ?>" rel="stylesheet">
    <link href="<?= BASE_URL ?>assets/css/dark.css?v=<?= $__darkCssV ?>" rel="stylesheet">
</head>
<body>
<div id="appLoader" class="app-loader d-none">
    <div class="spinner-border text-primary" role="status" aria-label="Cargando"></div>
</div>

<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="app-content">
        <?php include __DIR__ . '/navbar.php'; ?>
        <main class="container-fluid py-3">
