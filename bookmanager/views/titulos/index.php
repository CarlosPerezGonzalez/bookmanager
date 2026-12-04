<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$tituloModel = new Titulo($db);
$titulos = $tituloModel->getAll();

$activo = 'titulos';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Títulos</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item active">Títulos</li>
</ol>

<?php if (isset($_GET['ok'])): ?>
    <div class="alert alert-success">Operación realizada correctamente.</div>
<?php endif; ?>
<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= h($_GET['error']) ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-book-open me-1"></i> Listado de títulos</span>
        <a href="crear.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Nuevo título</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Título</th><th>Tipo</th><th>Editorial</th>
                    <th class="text-end">Precio</th><th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($titulos as $t): ?>
                <tr>
                    <td><?= h($t['id_titulo']) ?></td>
                    <td><?= h($t['titulo']) ?></td>
                    <td><?= h($t['tipo']) ?></td>
                    <td><?= h($t['nombre_pub']) ?></td>
                    <td class="text-end">$<?= number_format((float)$t['precio'], 2) ?></td>
                    <td class="text-end">
                        <a class="btn btn-warning btn-sm" href="editar.php?id=<?= urlencode($t['id_titulo']) ?>"><i class="fas fa-pen"></i> Editar</a>
                        <a class="btn btn-danger btn-sm" href="eliminar.php?id=<?= urlencode($t['id_titulo']) ?>"><i class="fas fa-trash"></i> Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$titulos): ?>
                <tr><td colspan="6" class="text-center text-muted">No hay títulos registrados.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
