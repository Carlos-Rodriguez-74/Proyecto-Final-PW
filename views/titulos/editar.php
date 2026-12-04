<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$error = '';

$id = trim((string)($_GET['id'] ?? $_POST['id_titulo'] ?? ''));
if ($id === '') {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreTitulo = trim((string)($_POST['titulo'] ?? ''));
    $idPub = trim((string)($_POST['id_pub'] ?? ''));
    $precioRaw = trim((string)($_POST['precio'] ?? ''));

    if ($nombreTitulo === '' || $idPub === '') {
        $error = 'El título y la editorial son obligatorios.';
    } elseif ($precioRaw !== '' && (float)$precioRaw < 0) {
        $error = 'El precio no puede ser negativo.';
    } elseif ($tituloModel->update($id, $_POST)) {
        header('Location: index.php?msg=' . urlencode('Título actualizado correctamente.'));
        exit;
    } else {
        $error = 'No se pudo actualizar el título.';
    }
}

$titulo = $tituloModel->getById($id);
if ($titulo === null) {
    header('Location: index.php');
    exit;
}

$basePath = '../../';
$pageTitle = 'Editar Título';
$activeMenu = 'titulos';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Editar Título</h1>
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
            Editando: <?= htmlspecialchars((string)$titulo['id_titulo'], ENT_QUOTES, 'UTF-8') ?>
        </h6>
    </div>
    <div class="card-body">
        <form method="POST" action="editar.php?id=<?= urlencode((string)$titulo['id_titulo']) ?>">
            <input type="hidden" name="id_titulo" value="<?= htmlspecialchars((string)$titulo['id_titulo'], ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>ID Título</label>
                    <input type="text" class="form-control" disabled
                           value="<?= htmlspecialchars((string)$titulo['id_titulo'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="titulo">Título *</label>
                    <input type="text" class="form-control" id="titulo" name="titulo"
                           maxlength="60" required value="<?= htmlspecialchars((string)$titulo['titulo'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-3">
                    <label for="tipo">Tipo *</label>
                    <input type="text" class="form-control" id="tipo" name="tipo"
                           maxlength="15" required value="<?= htmlspecialchars((string)$titulo['tipo'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="id_pub">Editorial *</label>
                    <select class="form-control" id="id_pub" name="id_pub" required>
                        <option value="">-- Selecciona una editorial --</option>
                        <?php $selectedPub = (string)($_POST['id_pub'] ?? $titulo['id_pub']); ?>
                        <?php foreach ($publicadores as $pub): ?>
                            <option value="<?= htmlspecialchars((string)$pub['id_pub'], ENT_QUOTES, 'UTF-8') ?>"
                                <?= $selectedPub === (string)$pub['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars((string)$pub['nombre_pub'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="precio">Precio</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio"
                           value="<?= htmlspecialchars((string)($titulo['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="avance">Avance</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance"
                           value="<?= htmlspecialchars((string)($titulo['avance'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="total_ventas">Total Ventas</label>
                    <input type="number" min="0" class="form-control" id="total_ventas" name="total_ventas"
                           value="<?= htmlspecialchars((string)($titulo['total_ventas'] ?? 0), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="contrato">Contrato</label>
                    <?php $contratoVal = (string)($_POST['contrato'] ?? $titulo['contrato']); ?>
                    <select class="form-control" id="contrato" name="contrato">
                        <option value="1" <?= $contratoVal === '1' ? 'selected' : '' ?>>Sí (1)</option>
                        <option value="0" <?= $contratoVal === '0' ? 'selected' : '' ?>>No (0)</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="fecha_pub">Fecha Publicación</label>
                    <?php
                    $fechaFormatted = !empty($titulo['fecha_pub'])
                        ? date('Y-m-d\TH:i', strtotime((string)$titulo['fecha_pub']))
                        : date('Y-m-d\TH:i');
                    ?>
                    <input type="datetime-local" class="form-control" id="fecha_pub" name="fecha_pub"
                           value="<?= htmlspecialchars($fechaFormatted, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-8">
                    <label for="notas">Notas</label>
                    <input type="text" class="form-control" id="notas" name="notas"
                           maxlength="255" value="<?= htmlspecialchars((string)$titulo['notas'], ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Actualizar Título
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>