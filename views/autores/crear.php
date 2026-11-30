<h2 class="fw-bold mb-4">Registrar Nuevo Autor</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card shadow-sm border-0 p-4" style="max-width: 750px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">ID Autor (XXX-XX-XXXX) *</label>
                <input type="text" name="id_autor" class="form-control" maxlength="11" placeholder="999-99-9999" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Nombre *</label>
                <input type="text" name="nombre" class="form-control" maxlength="15" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Apellido *</label>
                <input type="text" name="apellido" class="form-control" maxlength="15" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Teléfono</label>
                <input type="text" name="telefono" class="form-control" maxlength="12" placeholder="809 555-1234">
            </div>
            <div class="col-md-8">
                <label class="form-label">Dirección</label>
                <input type="text" name="direccion" class="form-control" maxlength="20">
            </div>
            <div class="col-md-4">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" maxlength="15">
            </div>
            <div class="col-md-2">
                <label class="form-label">Estado</label>
                <input type="text" name="estado" class="form-control" maxlength="2" placeholder="DN">
            </div>
            <div class="col-md-3">
                <label class="form-label">País (3)</label>
                <input type="text" name="pais" class="form-control" maxlength="3" placeholder="DOM" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Cód. Postal</label>
                <input type="number" name="cod_postal" class="form-control" max="99999" value="10101">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-dark">Guardar Autor</button>
            <a href="index.php?modulo=autores&accion=listar" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
