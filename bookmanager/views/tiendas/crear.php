<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());
$errores = [];
$datos = $_POST;
$esEdicion = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = $tiendaModel->validar($_POST, true);
    if (!$errores) {
        try {
            $tiendaModel->create($_POST);
            header('Location: index.php?ok=1');
            exit;
        } catch (PDOException $e) {
            $errores[] = ($e->getCode() === '23000')
                ? 'Ya existe una tienda con ese ID.'
                : 'No se pudo guardar: ' . $e->getMessage();
        }
    }
}

$activo = 'tiendas';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Nueva tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Crear</li>
</ol>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
