<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$basePath = '../../';$pageTitle = 'Títulos';
$activeMenu = 'titulos';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos =$tituloModel->getAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Catálogo de Títulos</h1>
    <a href="crear.php" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50 mr-1"></i> Nuevo Título
    </a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars((string)$_GET['msg'], ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Libros Registrados</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Editorial</th>
                        <th>Precio</th>
                        <th>Ventas</th>
                        <th>Contrato</th>
                        <th style="width: 130px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($titulos)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No hay títulos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($titulos as$titulo): ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$titulo['id_titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$titulo['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)$titulo['tipo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($titulo['nombre_pub'] ?? $titulo['id_pub']), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?= $titulo['precio'] !== null
                                        ? '$' . number_format((float)$titulo['precio'], 2)
                                        : '<span class="text-muted">N/D</span>' ?>
                                </td>
                                <td><?= htmlspecialchars((string)($titulo['total_ventas'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?= (string)$titulo['contrato'] === '1'
                                        ? '<span class="badge badge-success">Sí</span>'
                                        : '<span class="badge badge-secondary">No</span>' ?>
                                </td>
                                <td>
                                    <a href="editar.php?id=<?= urlencode((string)$titulo['id_titulo']) ?>"
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?= urlencode((string)$titulo['id_titulo']) ?>"
                                       class="btn btn-danger btn-sm" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>