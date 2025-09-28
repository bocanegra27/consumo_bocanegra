<?php
require_once __DIR__ . '/../modelo/DashboardService.php';
require_once __DIR__ . '/../../../core/AuthGuard.php';

class DashboardController {
    private $dashboardService;

    public function __construct() {
        $this->dashboardService = new DashboardService();
    }

    public function showDashboard() {
        requireLogin();
        $token = $_SESSION['jwt_token'];

        // Obtenemos todas las estadísticas
        $totalUsuariosActivos = $this->dashboardService->contarUsuariosActivos($token);
        $totalUsuariosInactivos = $this->dashboardService->contarUsuariosInactivos($token);
        $totalContactos = $this->dashboardService->contarContactosNuevos($token);
        
        $pedidosEnDiseño = $this->dashboardService->contarPedidosPorEstado('diseño', $token);
        $pedidosEnTallado = $this->dashboardService->contarPedidosPorEstado('tallado', $token);
        $pedidosEnEngaste = $this->dashboardService->contarPedidosPorEstado('engaste', $token);
        $pedidosEnPulido = $this->dashboardService->contarPedidosPorEstado('pulido', $token);
        $pedidosCancelados = $this->dashboardService->contarPedidosPorEstado('cancelado', $token);

        // Pasamos todas las variables a la vista
        require_once __DIR__ . '/../vista/dashboard.php';
    }
}