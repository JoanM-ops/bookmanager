<h2 class="fw-bold mb-4">Registrar Nuevo Título</h2>
<?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<div class="card shadow-sm border-0 p-4" style="max-width: 800px;">
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">ID Título (ej. BU9001) *</label>
                <input type="text" name="id_titulo" class="form-control" maxlength="6" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Nombre del Libro *</label>
                <input type="text" name="titulo" class="form-control" maxlength="60" required>
            </div>
            <div class="col-md-5">
                <label class="form-label">Editorial (Publicador) *</label>
                <select name="id_pub" class="form-select" required>
                    <?php foreach ($publicadores as $p): ?>
                        <option value="<?= htmlspecialchars($p['id_pub']) ?>">
                            <?= htmlspecialchars($p['nombre_pub']) ?> (<?= htmlspecialchars($p['id_pub']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Categoría (Tipo)</label>
                <input type="text" name="tipo" class="form-control" maxlength="15" placeholder="business, popular_comp">
            </div>
            <div class="col-md-3">
                <label class="form-label">Precio ($)</label>
                <input type="number" step="0.01" name="precio" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Avance ($)</label>
                <input type="number" step="0.01" name="avance" class="form-control" value="0">
            </div>
            <div class="col-md-3">
                <label class="form-label">Total Ventas</label>
                <input type="number" name="total_ventas" class="form-control" value="0">
            </div>
            <div class="col-md-3">
                <label class="form-label">Contrato *</label>
                <select name="contrato" class="form-select">
                    <option value="1">1 - Activo</option>
                    <option value="0">0 - Pendiente</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Publicación *</label>
                <input type="date" name="fecha_pub" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Notas / Descripción</label>
                <input type="text" name="notas" class="form-control" maxlength="255">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-success">Guardar Título</button>
            <a href="index.php?modulo=titulos&accion=listar" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
