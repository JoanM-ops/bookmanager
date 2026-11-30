<div class="card border-danger shadow-sm mx-auto mt-4" style="max-width: 550px;">
    <div class="card-header bg-danger text-white fw-bold">Confirmar Eliminación</div>
    <div class="card-body">
        <p>¿Estás seguro de que deseas eliminar al autor <strong><?= htmlspecialchars(trim($autor['nombre']) . ' ' . trim($autor['apellido'])) ?></strong> (ID: <code><?= htmlspecialchars($autor['id_autor']) ?></code>)?</p>
        <form method="POST" class="d-flex gap-2">
            <button type="submit" class="btn btn-danger">Sí, Eliminar</button>
            <a href="index.php?modulo=autores&accion=listar" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
