<?php
declare(strict_types=1);

$basePath = $basePath ?? '../../';
$pageTitle = $pageTitle ?? 'BookManager';
$activeMenu = $activeMenu ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> - BookManager</title>

    <link href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
    <div id="wrapper">
        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="sidebar-brand-text mx-3">BookManager</div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item <?= $activeMenu === 'inicio' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Inicio</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">Gestión</div>

            <li class="nav-item <?= $activeMenu === 'tiendas' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>views/tiendas/index.php">
                    <i class="fas fa-fw fa-store"></i>
                    <span>Tiendas</span>
                </a>
            </li>

            <li class="nav-item <?= $activeMenu === 'titulos' ? 'active' : '' ?>">
                <a class="nav-link" href="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>views/titulos/index.php">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Títulos</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle" type="button"></button>
            </div>
        </ul>

        <!-- Contenedor -->
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" type="button">
                        <i class="fa fa-bars"></i>
                    </button>
                    <span class="h6 mb-0 text-gray-800 font-weight-bold">
                        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </nav>

                <!-- Inicio del contenido de la página -->
                <div class="container-fluid">