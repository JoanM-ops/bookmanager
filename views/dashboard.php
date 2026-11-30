<h2 class="fw-bold mb-4">Panel de Control — BookManager</h2>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <p class="text-muted text-uppercase small fw-semibold mb-1">Tiendas Registradas</p>
                    <h2 class="fw-bold mb-0"><?= $totalTiendas ?></h2>
                </div>
                <a href="index.php?modulo=tiendas&accion=listar" class="btn btn-primary">Gestionar Tiendas &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <p class="text-muted text-uppercase small fw-semibold mb-1">Títulos en Catálogo</p>
                    <h2 class="fw-bold mb-0"><?= $totalTitulos ?></h2>
                </div>
                <a href="index.php?modulo=titulos&accion=listar" class="btn btn-success">Gestionar Títulos &rarr;</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center p-4">
                <div>
                    <p class="text-muted text-uppercase small fw-semibold mb-1">Autores Registrados</p>
                    <h2 class="fw-bold mb-0"><?= $totalAutores ?></h2>
                </div>
                <a href="index.php?modulo=autores&accion=listar" class="btn btn-dark">Gestionar Autores &rarr;</a>
            </div>
        </div>
    </div>
</div>
