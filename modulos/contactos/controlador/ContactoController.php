<?php
require_once __DIR__ . '/../modelo/ContactoService.php';
require_once __DIR__ . '/../../../core/AuthGuard.php';

class ContactoController {
    private $contactoService;

    public function __construct() {
        $this->contactoService = new ContactoService();
    }

    /**
     * Muestra la lista de todos los mensajes de contacto.
     */
    public function listContactos() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $contactos = $this->contactoService->listarContactos($token);
        require_once __DIR__ . '/../vista/listar_contactos.php';
    }

    public function showContactoDetails() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $contactoId = $_GET['id'] ?? null;

        if (!$contactoId) {
            die("Error: No se especificó un ID.");
        }

        $contacto = $this->contactoService->obtenerContactoPorId((int)$contactoId, $token);

        if (!$contacto) {
            $error_message = "No se pudo encontrar el mensaje con ID " . htmlspecialchars($contactoId);
        }

        require_once __DIR__ . '/../vista/ver_contacto.php';
    }

    public function handleUpdate() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $contactoId = (int)($_POST['id'] ?? 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $contactoId > 0) {
            $updateData = [
                'estado' => $_POST['estado'] ?? 'pendiente',
                'notas' => $_POST['notas'] ?? ''
            ];

            $response = $this->contactoService->actualizarContacto($contactoId, $updateData, $token);

            if ($response['code'] === 200) {
                $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'El mensaje ha sido actualizado.'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Error al actualizar el mensaje.'];
            }
        }
        
        header('Location: index.php?module=contactos&action=showDetails&id=' . $contactoId);
        exit();
    }
}