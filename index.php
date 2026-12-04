<?php
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$basePath = '';
$pageTitle = 'Inicio';
$activeMenu = 'inicio';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$totalTiendas = count($tiendaModel->getAll());
$totalTitulos = count($tituloModel->getAll());

require_once __DIR__ . '/includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Panel Principal - BookManager</h1>
</div>

<div class="row">
    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Tiendas Registradas
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalTiendas ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-store fa-2x text-gray-300"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="views/tiendas/index.php" class="btn btn-primary btn-sm">Ir a Tiendas</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Títulos en Catálogo
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $totalTitulos ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-gray-300"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="views/titulos/index.php" class="btn btn-success btn-sm">Ir a Títulos</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>