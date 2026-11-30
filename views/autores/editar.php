<h2 class="fw-bold mb-4">Editar Autor (<?= htmlspecialchars($autor['id_autor']) ?>)</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card shadow-sm border-0 p-4" style="max-width: 750px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">ID Autor</label>
                <input type="text" class="form-control" value="<?= htmlspecialchars($autor['id_autor']) ?>" disabled>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" maxlength="15" value="<?= htmlspecialchars(trim($autor['nombre'])) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Apellido *</label>
                <input type="text" name="apellido" class="form-control" maxlength="15" value="<?= htmlspecialchars(trim($autor['apellido'])) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" maxlength="12" value="<?= htmlspecialchars($autor['telefono']) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" maxlength="20" value="<?= htmlspecialchars($autor['direccion']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" maxlength="15" value="<?= htmlspecialchars($autor['ciudad']) ?>">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" class="form-control" maxlength="2" value="<?= htmlspecialchars($autor['estado']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">País (3)</label>
                <input type="text" name="pais" class="form-control" maxlength="3" value="<?= htmlspecialchars($autor['pais']) ?>" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Cód. Postal</label>
                <input type="number" name="cod_postal" class="form-control" max="99999" value="<?= (int)$autor['cod_postal'] ?>">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-warning">Actualizar Autor</button>
            <a href="index.php?modulo=autores&accion=listar" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
