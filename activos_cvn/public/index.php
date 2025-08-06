<?php
// MODO DE DEPURACIÓN
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Definir la ruta raíz absoluta
define('ROOT_PATH', dirname(__DIR__));

session_start();

// Cargar clases base
require_once ROOT_PATH . '/app/config/database.php';
require_once ROOT_PATH . '/app/core/Database.php';

// Obtener la página solicitada de la URL
$page = $_GET['page'] ?? 'login';

// Si no estamos logueados y la página no es 'login', redirigimos al login.
// ESTA es la redirección de seguridad.
if ($page !== 'login' && !isset($_SESSION['usuario_id'])) {
    header('Location: index.php?page=login');
    exit();
}

// Si YA estamos logueados y tratamos de ir al login, nos manda al dashboard.
if ($page === 'login' && isset($_SESSION['usuario_id'])) {
    header('Location: index.php?page=dashboard');
    exit();
}

// Router Principal
switch ($page) {
    case 'dashboard':
        require_once ROOT_PATH . '/app/controllers/DashboardController.php';
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'activos':
        require_once ROOT_PATH . '/app/controllers/ActivoController.php';
        $controller = new ActivoController();
        $controller->index();
        break;
        
    case 'activo_crear':
        require_once ROOT_PATH . '/app/controllers/ActivoController.php';
        $controller = new ActivoController();
        $controller->showCreateForm();
        break;

    case 'activo_procesar_creacion':
        require_once ROOT_PATH . '/app/controllers/ActivoController.php';
        $controller = new ActivoController();
        $controller->processCreate();
        break;

    case 'activo_procesar_asignacion':
        require_once ROOT_PATH . '/app/controllers/ActivoController.php';
        $controller = new ActivoController();
        $controller->processAssignment();
        break;

    case 'logout':
        session_destroy();
        header('Location: index.php?page=login');
        exit();
        
    case 'login':
        require_once ROOT_PATH . '/app/controllers/LoginController.php';
        $controller = new LoginController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->authenticate();
        } else {
            $controller->index();
        }
        break;
        
    default:
        // Si la página solicitada no existe, vamos al dashboard (o a un error 404).
        header('Location: index.php?page=dashboard');
        exit();
}
?>