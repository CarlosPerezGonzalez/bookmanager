<?php if (!empty($errores)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $e): ?><li><?= h($e) ?></li><?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<form method="POST" class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">ID tienda *</label>
                <input type="text" name="id_tienda" maxlength="4" class="form-control"
                       value="<?= h($datos['id_tienda'] ?? '') ?>" <?= $esEdicion ? 'readonly' : '' ?>>
            </div>
            <div class="col-md-9">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre_tienda" maxlength="40" class="form-control"
                       value="<?= h($datos['nombre_tienda'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion_tienda" maxlength="60" class="form-control"
                       value="<?= h($datos['direccion_tienda'] ?? '') ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Ciudad *</label>
                <input type="text" name="ciudad" maxlength="20" class="form-control"
                       value="<?= h($datos['ciudad'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" maxlength="2" class="form-control"
                       value="<?= h($datos['estado'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Código postal</label>
                <input type="text" name="codigo_postal" maxlength="5" class="form-control"
                       value="<?= h($datos['codigo_postal'] ?? '') ?>">
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
