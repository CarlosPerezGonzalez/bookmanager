<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$tituloModel = new Titulo((new Database())->getConnection());
$publicadores = $tituloModel->getPublicadores();
$id = $_GET['id'] ?? '';
$datos = $tituloModel->getById($id);
if (!$datos) {
    header('Location: index.php?error=' . urlencode('El título no existe.'));
    exit;
}
$errores = [];
$esEdicion = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = array_merge($datos, $_POST, ['id_titulo' => $id]);
    $errores = $tituloModel->validar($datos, false);
    if (!$errores) {
        try {
            $tituloModel->update($id, $datos);
            header('Location: index.php?ok=1');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar: ' . $e->getMessage();
        }
    }
}

$activo = 'titulos';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Editar título</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Títulos</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
