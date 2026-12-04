<?php
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$publicadores = $tituloModel->getPublicadores();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idTitulo = trim((string)($_POST['id_titulo'] ?? ''));
    $nombreTitulo = trim((string)($_POST['titulo'] ?? ''));
    $idPub = trim((string)($_POST['id_pub'] ?? ''));
    $precioRaw = trim((string)($_POST['precio'] ?? ''));

    if ($idTitulo === '' || $nombreTitulo === '' || $idPub === '') {
        $error = 'El ID, el título y la editorial son obligatorios.';
    } elseif ($precioRaw !== '' && (float)$precioRaw < 0) {
        $error = 'El precio no puede ser negativo.';
    } elseif ($tituloModel->create($_POST)) {
        header('Location: index.php?msg=' . urlencode('Título creado correctamente.'));
        exit;
    } else {
        $error = 'No se pudo guardar el título. Verifica que el ID no esté duplicado.';
    }
}

$basePath = '../../';
$pageTitle = 'Nuevo Título';
$activeMenu = 'titulos';

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Registrar Nuevo Título</h1>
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
        <h6 class="m-0 font-weight-bold text-primary">Datos del Libro</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="crear.php">
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label for="id_titulo">ID Título (máx. 6) *</label>
                    <input type="text" class="form-control" id="id_titulo" name="id_titulo"
                           maxlength="6" required value="<?= htmlspecialchars((string)($_POST['id_titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-6">
                    <label for="titulo">Título *</label>
                    <input type="text" class="form-control" id="titulo" name="titulo"
                           maxlength="60" required value="<?= htmlspecialchars((string)($_POST['titulo'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-3">
                    <label for="tipo">Tipo *</label>
                    <input type="text" class="form-control" id="tipo" name="tipo"
                           maxlength="15" required placeholder="business"
                           value="<?= htmlspecialchars((string)($_POST['tipo'] ?? 'business'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="id_pub">Editorial *</label>
                    <select class="form-control" id="id_pub" name="id_pub" required>
                        <option value="">-- Selecciona una editorial --</option>
                        <?php $selectedPub = (string)($_POST['id_pub'] ?? ''); ?>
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
                           value="<?= htmlspecialchars((string)($_POST['precio'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="avance">Avance</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="avance" name="avance"
                           value="<?= htmlspecialchars((string)($_POST['avance'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="total_ventas">Total Ventas</label>
                    <input type="number" min="0" class="form-control" id="total_ventas" name="total_ventas"
                           value="<?= htmlspecialchars((string)($_POST['total_ventas'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-2">
                    <label for="contrato">Contrato</label>
                    <?php $contratoVal = (string)($_POST['contrato'] ?? '1'); ?>
                    <select class="form-control" id="contrato" name="contrato">
                        <option value="1" <?= $contratoVal === '1' ? 'selected' : '' ?>>Sí (1)</option>
                        <option value="0" <?= $contratoVal === '0' ? 'selected' : '' ?>>No (0)</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="fecha_pub">Fecha Publicación</label>
                    <input type="datetime-local" class="form-control" id="fecha_pub" name="fecha_pub"
                           value="<?= htmlspecialchars((string)($_POST['fecha_pub'] ?? date('Y-m-d\TH:i')), ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <div class="form-group col-md-8">
                    <label for="notas">Notas</label>
                    <input type="text" class="form-control" id="notas" name="notas"
                           maxlength="255" value="<?= htmlspecialchars((string)($_POST['notas'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Guardar Título
            </button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>