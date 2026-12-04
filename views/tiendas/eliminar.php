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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    if ($tiendaModel->delete($id)) {
        header('Location: index.php?msg=' . urlencode('Tienda eliminada correctamente.'));
        exit;
    }
    $error = 'No se pudo eliminar la tienda.';
}

$tienda = $tiendaModel->getById($id);
if ($tienda === null) {
    header('Location: index.php');
    exit;
}

$basePath = '../../';
$pageTitle = 'Eliminar Tienda';
$activeMenu = 'tiendas';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Confirmar Eliminación</h1>
    <a href="index.php" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left fa-sm mr-1"></i> Cancelar
    </a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>

<div class="card border-left-danger shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-danger">¿Deseas eliminar esta tienda?</h6>
    </div>
    <div class="card-body">
        <p class="mb-3">
            Vas a eliminar la tienda <strong><?= htmlspecialchars((string)$tienda['nombre_tienda'], ENT_QUOTES, 'UTF-8') ?></strong>
            (ID: <code><?= htmlspecialchars((string)$tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?></code>). Esta acción no se puede deshacer.
        </p>

        <form method="POST" action="eliminar.php?id=<?= urlencode((string)$tienda['id_tienda']) ?>">
            <input type="hidden" name="id_tienda" value="<?= htmlspecialchars((string)$tienda['id_tienda'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" name="confirmar" value="1" class="btn btn-danger">
                <i class="fas fa-trash mr-1"></i> Sí, eliminar
            </button>
            <a href="index.php" class="btn btn-secondary ml-2">Cancelar</a>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>