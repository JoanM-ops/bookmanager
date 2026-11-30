<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Catálogo de Títulos (Libros)</h2>
    <a href="index.php?modulo=titulos&accion=crear" class="btn btn-success">
        <i class="bi bi-plus-circle me-1"></i> Nuevo Título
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
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th>Publicación</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($titulos as $t): ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($t['id_titulo']) ?></td>
                    <td><?= htmlspecialchars($t['titulo']) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($t['tipo']) ?></span></td>
                    <td><?= htmlspecialchars($t['nombre_pub'] ?? $t['id_pub']) ?></td>
                    <td><?= $t['precio'] !== null ? '$' . number_format((float)$t['precio'], 2) : '<span class="text-muted">N/D</span>' ?></td>
                    <td><?= $t['total_ventas'] !== null ? number_format((int)$t['total_ventas']) : '0' ?></td>
                    <td><?= date('Y-m-d', strtotime($t['fecha_pub'])) ?></td>
                    <td class="text-end">
                        <a href="index.php?modulo=titulos&accion=editar&id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <a href="index.php?modulo=titulos&accion=eliminar&id=<?= urlencode($t['id_titulo']) ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
