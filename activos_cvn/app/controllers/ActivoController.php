<?php
require_once ROOT_PATH . '/app/models/ActivoModel.php';
require_once ROOT_PATH . '/app/models/UsuarioModel.php';

class ActivoController {
    public function index() {
        $activoModel = new ActivoModel();
        $usuarioModel = new UsuarioModel();

        // 1. Obtenemos la lista de activos.
        $activos = $activoModel->getActivos();
        
        // 2. OBTENEMOS LA LISTA DE SUPERVISORES (LA PIEZA CLAVE)
        $supervisores = $usuarioModel->getSupervisores();

        // 3. Cargamos las vistas y les pasamos los datos.
        require_once ROOT_PATH . '/templates/layouts/header.php';
        require_once ROOT_PATH . '/templates/pages/activos/lista.php';
        require_once ROOT_PATH . '/templates/layouts/footer.php';
    }
    
    // --- Todos los demás métodos que ya teníamos ---
    
    public function showCreateForm() {
        require_once ROOT_PATH . '/templates/layouts/header.php';
        require_once ROOT_PATH . '/templates/pages/activos/crear.php';
        require_once ROOT_PATH . '/templates/layouts/footer.php';
    }
    
    public function processCreate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=activos'); exit;
        }
        $data = ['nombre_activo' => $_POST['nombre_activo'] ?? '', 'descripcion' => $_POST['descripcion'] ?? '', 'serial' => $_POST['serial'] ?? '', 'modelo' => $_POST['modelo'] ?? '', 'marca' => $_POST['marca'] ?? ''];
        if (empty($data['nombre_activo'])) {
            $error = "El nombre del activo es obligatorio.";
            require_once ROOT_PATH . '/templates/layouts/header.php';
            require_once ROOT_PATH . '/templates/pages/activos/crear.php';
            require_once ROOT_PATH . '/templates/layouts/footer.php';
            return;
        }
        $activoModel = new ActivoModel();
        $success = $activoModel->create($data, $_SESSION['usuario_id']);
        if ($success) {
            header('Location: index.php?page=activos&status=created'); exit;
        } else {
            $error = "Hubo un error al guardar el activo.";
            require_once ROOT_PATH . '/templates/layouts/header.php';
            require_once ROOT_PATH . '/templates/pages/activos/crear.php';
            require_once ROOT_PATH . '/templates/layouts/footer.php';
        }
    }
    
    public function processAssignment() {
        header('Content-Type: application/json');
        $data = json_decode(file_get_contents('php://input'), true);

        $asset_id = $data['asset_id'] ?? null;
        $supervisor_id = $data['supervisor_id'] ?? null;
        $firma_digital = $data['firma_digital'] ?? null;
        $admin_id = $_SESSION['usuario_id'] ?? null;

        if (!$asset_id || !$supervisor_id || !$firma_digital || !$admin_id) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos esenciales.']);
            return;
        }
        $activoModel = new ActivoModel();
        $resultado = $activoModel->assignToSupervisor($asset_id, $supervisor_id, $admin_id, $firma_digital);
        if ($resultado) {
            echo json_encode(['success' => true, 'message' => 'Activo asignado correctamente.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo completar la asignación.']);
        }
    }
}