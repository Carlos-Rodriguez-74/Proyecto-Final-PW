<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$error = '';

$id = trim((string)($_GET['id'] ?? $_POST['id_tienda'] ?? ''));
if ($id === '') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim((string)($_POST['nombre_tienda'] ?? ''));
    if ($nombre === '') {
        $error = 'El nombre de la tienda no puede estar vacío.';
    } elseif ($tiendaModel->update($id, $_POST)) {
        header('Location: index.php?msg=' . urlencode('Tienda actualizada correctamente.'));
        exit;
    } else {
        $error = 'No se pudo actualizar la tienda.';
    }
}

$tienda = $tiendaModel->getById($id);
if ($tienda === null) {
    header('Location: index.php');
    exit;
}

$basePath = '../../';
$pageTitle = 'Editar Tienda';
$activeMenu = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Editar Tienda</h1>
    <a href="index.php" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Volver
    </a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">
            Editando: <?= htmlspecialchars((string)$tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="editar.php?id=<?= urlencode((string)$tienda['id_tienda']) ?>">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars((string)$tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>ID Tienda</label>
                    <input type="text" class="form-control" disabled
                           value="<?= htmlspecialchars((string)$tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-9">
                    <label for="nombre_tienda">Nombre de la Tienda *</label>
                    <input type="text" class="form-control" id="nombre_tienda" name="nombre_tienda"
                           maxlength="40" required value="<?= htmlspecialchars((string)$tienda['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="direcc_tienda">Dirección</label>
                <input type="text" class="form-control" id="direcc_tienda" name="direcc_tienda"
                       maxlength="40" value="<?= htmlspecialchars((string)$tienda['direcc_tienda'], ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="ciudad">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad"
                           maxlength="15" value="<?= htmlspecialchars((string)$tienda['ciudad'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="estado">Estado (2)</label>
                    <input type="text" class="form-control" id="estado" name="estado"
                           maxlength="2" value="<?= htmlspecialchars((string)$tienda['estado'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="pais">País (3)</label>
                    <input type="text" class="form-control" id="pais" name="pais"
                           maxlength="3" value="<?= htmlspecialchars((string)$tienda['pais'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="cod_postal">Código Postal</label>
                    <input type="text" class="form-control" id="cod_postal" name="cod_postal"
                           maxlength="5" value="<?= htmlspecialchars((string)$tienda['cod_postal'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="terminos">Términos</label>
                    <input type="text" class="form-control" id="terminos" name="terminos"
                           maxlength="6" value="<?= htmlspecialchars((string)$tienda['terminos'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Actualizar Tienda
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>