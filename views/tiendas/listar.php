<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Gestión de Tiendas</h2>
    <a href="index.php?modulo=tiendas&accion=crear" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Nueva Tienda
    </a>
</div>

<?php if (($_GET['msg'] ?? '') === 'ok'): ?>
    <div class="alert alert-success alert-dismissible fade show">
        Operación realizada correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dirección</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th>Cód. Postal</th>
                    <th>Términos</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $t): ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($t['id_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['nombre_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['direcc_tienda']) ?></td>
                    <td><?= htmlspecialchars($t['ciudad']) ?></td>
                    <td><?= htmlspecialchars($t['estado']) ?></td>
                    <td><?= htmlspecialchars($t['pais']) ?></td>
                    <td><?= htmlspecialchars($t['cod_postal']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($t['terminos']) ?></span></td>
                    <td class="text-end">
                        <a href="index.php?modulo=tiendas&accion=editar&id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <a href="index.php?modulo=tiendas&accion=eliminar&id=<?= urlencode($t['id_tienda']) ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
