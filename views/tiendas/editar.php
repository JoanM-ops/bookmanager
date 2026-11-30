<h2 class="fw-bold mb-4">Editar Tienda (<?= htmlspecialchars($tienda['id_tienda']) ?>)</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card shadow-sm border-0 p-4" style="max-width: 750px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">ID Tienda</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($tienda['id_tienda']) ?>" disabled>
            </div>
            <div class="col-md-8">
                <label class="form-label">Nombre de la Tienda *</label>
                <input type="text" name="nombre_tienda" class="form-control" maxlength="40" value="<?= htmlspecialchars($tienda['nombre_tienda']) ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direcc_tienda" class="form-control" maxlength="40" value="<?= htmlspecialchars($tienda['direcc_tienda']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" maxlength="15" value="<?= htmlspecialchars($tienda['ciudad']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" class="form-control" maxlength="2" value="<?= htmlspecialchars($tienda['estado']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">País (3)</label>
                <input type="text" name="pais" class="form-control" maxlength="3" value="<?= htmlspecialchars($tienda['pais']) ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Cód. Postal</label>
                <input type="text" name="cod_postal" class="form-control" maxlength="5" value="<?= htmlspecialchars($tienda['cod_postal']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Términos *</label>
                <select name="terminos" class="form-select" required>
                    <?php foreach (['Net 30', 'Net 60', 'Net 15'] as $term): ?>
                        <option value="<?= $term ?>" <?= $tienda['terminos'] === $term ? 'selected' : '' ?>><?= $term ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-warning">Actualizar Tienda</button>
            <a href="index.php?modulo=tiendas&accion=listar" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
