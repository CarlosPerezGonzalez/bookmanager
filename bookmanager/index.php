<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();
$totalTiendas = (new Tienda($db))->count();
$totalTitulos = (new Titulo($db))->count();

$activo = 'inicio';
include __DIR__ . '/includes/header.php';
?>
<h1 class="mt-4">Inicio</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Panel de BookManager</li>
</ol>

<div class="row">
    <div class="col-xl-6 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                <div class="fs-1 fw-bold"><?= $totalTiendas ?></div>
                Tiendas registradas
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= BASE_URL ?>/views/tiendas/index.php">Ver tiendas</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-6 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                <div class="fs-1 fw-bold"><?= $totalTitulos ?></div>
                Títulos en inventario
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link" href="<?= BASE_URL ?>/views/titulos/index.php">Ver títulos</a>
                <div class="small text-white"><i class="fas fa-angle-right"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header"><i class="fas fa-circle-info me-1"></i> Bienvenido</div>
    <div class="card-body">
        BookManager permite gestionar el inventario de libros (títulos) y la red de distribución (tiendas).
        Usa el menú lateral para navegar.
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
