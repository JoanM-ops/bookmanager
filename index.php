<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';
require_once __DIR__ . '/models/Autor.php';

$database = new Database();
$db = $database->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);
$autorModel  = new Autor($db);

$modulo = $_GET['modulo'] ?? 'dashboard';
$accion = $_GET['accion'] ?? 'listar';
$id     = $_GET['id'] ?? null;
$error  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($modulo === 'tiendas') {
            if ($accion === 'crear') {
                $tiendaModel->crear($_POST);
                header('Location: index.php?modulo=tiendas&accion=listar&msg=ok');
                exit;
            } elseif ($accion === 'editar' && $id) {
                $tiendaModel->actualizar($id, $_POST);
                header('Location: index.php?modulo=tiendas&accion=listar&msg=ok');
                exit;
            } elseif ($accion === 'eliminar' && $id) {
                $tiendaModel->eliminar($id);
                header('Location: index.php?modulo=tiendas&accion=listar&msg=ok');
                exit;
            }
        } elseif ($modulo === 'titulos') {
            if ($accion === 'crear') {
                $tituloModel->crear($_POST);
                header('Location: index.php?modulo=titulos&accion=listar&msg=ok');
                exit;
            } elseif ($accion === 'editar' && $id) {
                $tituloModel->actualizar($id, $_POST);
                header('Location: index.php?modulo=titulos&accion=listar&msg=ok');
                exit;
            } elseif ($accion === 'eliminar' && $id) {
                $tituloModel->eliminar($id);
                header('Location: index.php?modulo=titulos&accion=listar&msg=ok');
                exit;
            }
        } elseif ($modulo === 'autores') {
            if ($accion === 'crear') {
                $autorModel->crear($_POST);
                header('Location: index.php?modulo=autores&accion=listar&msg=ok');
                exit;
            } elseif ($accion === 'editar' && $id) {
                $autorModel->actualizar($id, $_POST);
                header('Location: index.php?modulo=autores&accion=listar&msg=ok');
                exit;
            } elseif ($accion === 'eliminar' && $id) {
                $autorModel->eliminar($id);
                header('Location: index.php?modulo=autores&accion=listar&msg=ok');
                exit;
            }
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

include __DIR__ . '/includes/header.php';

if ($modulo === 'tiendas') {
    if ($accion === 'crear') {
        include __DIR__ . '/views/tiendas/crear.php';
    } elseif ($accion === 'editar' && $id) {
        $tienda = $tiendaModel->obtenerPorId($id);
        include __DIR__ . '/views/tiendas/editar.php';
    } elseif ($accion === 'eliminar' && $id) {
        $tienda = $tiendaModel->obtenerPorId($id);
        include __DIR__ . '/views/tiendas/eliminar.php';
    } else {
        $tiendas = $tiendaModel->obtenerTodos();
        include __DIR__ . '/views/tiendas/listar.php';
    }
} elseif ($modulo === 'titulos') {
    $publicadores = $tituloModel->obtenerPublicadores();
    if ($accion === 'crear') {
        include __DIR__ . '/views/titulos/crear.php';
    } elseif ($accion === 'editar' && $id) {
        $titulo = $tituloModel->obtenerPorId($id);
        include __DIR__ . '/views/titulos/editar.php';
    } elseif ($accion === 'eliminar' && $id) {
        $titulo = $tituloModel->obtenerPorId($id);
        include __DIR__ . '/views/titulos/eliminar.php';
    } else {
        $titulos = $tituloModel->obtenerTodos();
        include __DIR__ . '/views/titulos/listar.php';
    }
} elseif ($modulo === 'autores') {
    if ($accion === 'crear') {
        include __DIR__ . '/views/autores/crear.php';
    } elseif ($accion === 'editar' && $id) {
        $autor = $autorModel->obtenerPorId($id);
        include __DIR__ . '/views/autores/editar.php';
    } elseif ($accion === 'eliminar' && $id) {
        $autor = $autorModel->obtenerPorId($id);
        include __DIR__ . '/views/autores/eliminar.php';
    } else {
        $autores = $autorModel->obtenerTodos();
        include __DIR__ . '/views/autores/listar.php';
    }
} else {
    $totalTiendas = count($tiendaModel->obtenerTodos());
    $totalTitulos = count($tituloModel->obtenerTodos());
    $totalAutores = count($autorModel->obtenerTodos());
    include __DIR__ . '/views/dashboard.php';
}

include __DIR__ . '/includes/footer.php';
