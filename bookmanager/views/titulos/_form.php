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
                <label class="form-label">ID título *</label>
                <input type="text" name="id_titulo" maxlength="6" class="form-control"
                       value="<?= h($datos['id_titulo'] ?? '') ?>" <?= $esEdicion ? 'readonly' : '' ?>>
            </div>
            <div class="col-md-9">
                <label class="form-label">Título *</label>
                <input type="text" name="titulo" maxlength="80" class="form-control"
                       value="<?= h($datos['titulo'] ?? '') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Tipo</label>
                <input type="text" name="tipo" maxlength="12" class="form-control"
                       value="<?= h($datos['tipo'] ?? '') ?>">
            </div>
            <div class="col-md-5">
                <label class="form-label">Editorial *</label>
                <select name="id_pub" class="form-select">
                    <option value="">-- Seleccione una editorial --</option>
                    <?php foreach ($publicadores as $p): ?>
                        <option value="<?= h($p['id_pub']) ?>" <?= (($datos['id_pub'] ?? '') === $p['id_pub']) ? 'selected' : '' ?>>
                            <?= h($p['nombre_pub']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Precio *</label>
                <input type="number" step="0.01" name="precio" class="form-control"
                       value="<?= h($datos['precio'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label">Notas</label>
                <textarea name="notas" rows="2" maxlength="200" class="form-control"><?= h($datos['notas'] ?? '') ?></textarea>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i> Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </div>
</form>
