<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$tiendaModel = new Tienda((new Database())->getConnection());
$id = $_GET['id'] ?? '';
$datos = $tiendaModel->getById($id);
if (!$datos) {
    header('Location: index.php?error=' . urlencode('La tienda no existe.'));
    exit;
}
$errores = [];
$esEdicion = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos = array_merge($datos, $_POST, ['id_tienda' => $id]);
    $errores = $tiendaModel->validar($datos, false);
    if (!$errores) {
        try {
            $tiendaModel->update($id, $datos);
            header('Location: index.php?ok=1');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar: ' . $e->getMessage();
        }
    }
}

$activo = 'tiendas';
include __DIR__ . '/../../includes/header.php';
?>
<h1 class="mt-4">Editar tienda</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/index.php">Inicio</a></li>
    <li class="breadcrumb-item"><a href="index.php">Tiendas</a></li>
    <li class="breadcrumb-item active">Editar</li>
</ol>
<?php include __DIR__ . '/_form.php'; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
