<?php
require_once __DIR__ . '/../modelo/PersonalizacionService.php';
require_once __DIR__ . '/../../../core/AuthGuard.php';

class PersonalizacionController {
    private $personalizacionService;

    public function __construct() {
        $this->personalizacionService = new PersonalizacionService();
    }

    /**
     * Muestra la lista de todas las personalizaciones.
     */
    public function listPersonalizaciones() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $personalizaciones = $this->personalizacionService->listarPersonalizaciones($token);
        
        require_once __DIR__ . '/../vista/listar_personalizaciones.php';
    }

    public function showPersonalizacionDetails() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $personalizacionId = $_GET['id'] ?? null;

        if (!$personalizacionId) {
            die("Error: No se especificó un ID.");
        }

        $personalizacion = $this->personalizacionService->obtenerPersonalizacionPorId((int)$personalizacionId, $token);

        if (!$personalizacion) {
            $error_message = "No se pudo encontrar la personalización con ID " . htmlspecialchars($personalizacionId);
        }

        require_once __DIR__ . '/../vista/ver_personalizacion.php';
    }
}