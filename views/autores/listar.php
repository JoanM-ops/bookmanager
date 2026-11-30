<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Gestión de Autores</h2>
    <a href="index.php?modulo=autores&accion=crear" class="btn btn-dark">
        <i class="bi bi-plus-circle me-1"></i> Nuevo Autor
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
                    <th>ID Autor</th>
                    <th>Apellido</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>País</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($autores as $a): ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($a['id_autor']) ?></td>
                    <td><?= htmlspecialchars(trim($a['apellido'])) ?></td>
                    <td><?= htmlspecialchars(trim($a['nombre'])) ?></td>
                    <td><?= htmlspecialchars($a['telefono']) ?></td>
                    <td><?= htmlspecialchars($a['ciudad']) ?></td>
                    <td><?= htmlspecialchars($a['estado']) ?></td>
                    <td><?= htmlspecialchars($a['pais']) ?></td>
                    <td class="text-end">
                        <a href="index.php?modulo=autores&accion=editar&id=<?= urlencode($a['id_autor']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <a href="index.php?modulo=autores&accion=eliminar&id=<?= urlencode($a['id_autor']) ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
