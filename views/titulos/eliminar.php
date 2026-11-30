<div class="card border-danger shadow-sm mx-auto mt-4" style="max-width: 550px;">
    <div class="card-header bg-danger text-white fw-bold">Confirmar Eliminación</div>
    <div class="card-body">
        <p>¿Estás seguro de que deseas eliminar el libro <strong><?= htmlspecialchars($titulo['titulo']) ?></strong> (ID: <code><?= htmlspecialchars($titulo['id_titulo']) ?></code>)?</p>
        <form method="POST" class="d-flex gap-2">
            <button type="submit" class="btn btn-danger">Sí, Eliminar</button>
            <a href="index.php?modulo=titulos&accion=listar" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
