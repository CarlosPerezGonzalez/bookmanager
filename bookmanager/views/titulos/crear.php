<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());
$publicadores = $tituloModel->getPublicadores();
$errores = [];
$datos = $_POST;
$esEdicion = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errores = $tituloModel->validar($_POST, true);
    if (!$errores) {
        try {
            $tituloModel->create($_POST);
            header('Location: index.php?ok=1');
            exit;
        } catch (PDOException $e) {
            $errores[] = ($e->getCode() === '23000')
                ? 'Ya existe un título con ese ID, o la editorial no es válida.'
                : 'No se pudo guardar: ' . $e->getMessage();
        }
    }
}

$activo = 'titulos';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Nuevo título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Crear</li>
</ol>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
