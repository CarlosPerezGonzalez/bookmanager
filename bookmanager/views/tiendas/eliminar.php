<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());
$id = $_GET['id'] ?? ($_POST['id'] ?? '');
$tienda = $tiendaModel->getById($id);
if (!$tienda) {
    header('Location: index.php?error=' . urlencode('La tienda no existe.'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tiendaModel->delete($id);
        header('Location: index.php?ok=1');
    } catch (PDOException $e) {
        header('Location: index.php?error=' . urlencode('No se puede eliminar: la tienda tiene registros relacionados.'));
    }
    exit;
}

$activo = 'tiendas';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Eliminar tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Eliminar</li>
</ol>
<div class="card border-danger mb-4">
    <div class="card-header bg-danger text-white">Confirmar eliminación</div>
    <div class="card-body">
        <p>¿Seguro que deseas eliminar la tienda <strong><?= h($tienda['nombre_tienda']) ?></strong> (ID <?= h($tienda['id_tienda']) ?>)?</p>
        <p class="text-muted mb-0">Esta acción no se puede deshacer.</p>
    </div>
    <div class="card-footer">
        <form method="POST" class="d-inline">
            <input type="hidden" name="id" value="<?= h($id) ?>">
            <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i> Sí, eliminar</button>
        </form>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
