<?php
require_once ROOT_PATH . '/app/models/ActivoModel.php';

class DashboardController {
    public function index() {
        $activoModel = new ActivoModel();
        
        $estadisticas = $activoModel->getEstadisticas();

        require_once ROOT_PATH . '/templates/layouts/header.php';
        require_once ROOT_PATH . '/templates/pages/dashboard.php';
        require_once ROOT_PATH . '/templates/layouts/footer.php';
    }
}