<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookManager | Gestión de Librerías</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="d-flex min-vh-100">
    <nav class="bg-dark text-white p-3" style="width: 240px; flex-shrink: 0;">
        <a href="index.php" class="d-flex align-items-center mb-4 text-white text-decoration-none fs-4 fw-bold">
            <i class="bi bi-book-half text-warning me-2"></i> BookManager
        </a>
        <ul class="nav nav-pills flex-column gap-2">
            <li class="nav-item">
                <a href="index.php" class="nav-link text-white <?= ($modulo ?? 'dashboard') === 'dashboard' ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Inicio
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?modulo=tiendas&accion=listar" class="nav-link text-white <?= ($modulo ?? '') === 'tiendas' ? 'active' : '' ?>">
                    <i class="bi bi-shop me-2"></i> Tiendas
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?modulo=titulos&accion=listar" class="nav-link text-white <?= ($modulo ?? '') === 'titulos' ? 'active' : '' ?>">
                    <i class="bi bi-journal-bookmark me-2"></i> Títulos (Libros)
                </a>
            </li>
            <li class="nav-item">
                <a href="index.php?modulo=autores&accion=listar" class="nav-link text-white <?= ($modulo ?? '') === 'autores' ? 'active' : '' ?>">
                    <i class="bi bi-people me-2"></i> Autores
                </a>
            </li>
        </ul>
    </nav>
    <main class="flex-grow-1 p-4">
