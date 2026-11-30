<h2 class="fw-bold mb-4">Registrar Nueva Tienda</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card shadow-sm border-0 p-4" style="max-width: 750px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">ID Tienda (máx. 4 chars) *</label>
                <input type="text" name="id_tienda" class="form-control" maxlength="4" placeholder="ej. 9001" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Nombre de la Tienda *</label>
                <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required>
            </div>
            <div class="col-12">
                <label class="form-label">Dirección</label>
                <input type="text" name="direcc_tienda" class="form-control" maxlength="40">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ciudad (máx. 15)</label>
                <input type="text" name="ciudad" class="form-control" maxlength="15">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" class="form-control" maxlength="2" placeholder="DN">
            </div>
            <div class="col-md-2">
                <label class="form-label">País (3)</label>
                <input type="text" name="pais" class="form-control" maxlength="3" placeholder="DOM" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Cód. Postal</label>
                <input type="text" name="cod_postal" class="form-control" maxlength="5">
            </div>
            <div class="col-md-2">
                <label class="form-label">Términos *</label>
                <select name="terminos" class="form-select" required>
                    <option value="Net 30">Net 30</option>
                    <option value="Net 60">Net 60</option>
                    <option value="Net 15">Net 15</option>
                </select>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Guardar Tienda</button>
            <a href="index.php?modulo=tiendas&accion=listar" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
