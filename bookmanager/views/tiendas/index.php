<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$tiendaModel = new Tienda($db);
$tiendas = $tiendaModel->getAll();

$activo = 'tiendas';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Tiendas</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item active">Tiendas</li>
</ol>

<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Operación realizada correctamente.</div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= h($_GET['error']) ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-store me-1"></i> Listado de tiendas</span>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Nueva tienda</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Nombre</th><th>Dirección</th><th>Ciudad</th>
                    <th>Estado</th><th>C.P.</th><th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td><?= h($t['id_tienda']) ?></td>
                    <td><?= h($t['nombre_tienda']) ?></td>
                    <td><?= h($t['direccion_tienda']) ?></td>
                    <td><?= h($t['ciudad']) ?></td>
                    <td><?= h($t['estado']) ?></td>
                    <td><?= h($t['codigo_postal']) ?></td>
                    <td class="text-end">
                        <a class="btn btn-warning btn-sm" href="editar.php?id=<?= urlencode($t['id_tienda']) ?>"><i class="fas fa-pen"></i> Editar</a>
                        <a class="btn btn-danger btn-sm" href="eliminar.php?id=<?= urlencode($t['id_tienda']) ?>"><i class="fas fa-trash"></i> Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$tiendas): ?>
                <tr><td colspan="7" class="text-center text-muted">No hay tiendas registradas.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
