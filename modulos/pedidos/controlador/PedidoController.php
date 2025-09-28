<?php
require_once __DIR__ . '/../modelo/PedidoService.php';
require_once __DIR__ . '/../modelo/EstadoPedidoService.php';
require_once __DIR__ . '/../../../modulos/usuarios/modelo/UsuarioService.php';
require_once __DIR__ . '/../../../core/AuthGuard.php';

class PedidoController {
    private $pedidoService;
    private $estadoPedidoService;
    private $usuarioService;

    public function __construct() {
        $this->pedidoService = new PedidoService();
        $this->estadoPedidoService = new EstadoPedidoService();
        $this->usuarioService = new UsuarioService();
    }

    public function listPedidos() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $pedidos = $this->pedidoService->listarPedidos($token);
        require_once __DIR__ . '/../vista/listar_pedidos.php';
    }

    public function showPedidoDetails() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $pedidoId = $_GET['id'] ?? null;
        if (!$pedidoId) { die("Error: No se especificó un ID de pedido."); }

        // 1. Obtenemos el pedido
        $pedido = $this->pedidoService->obtenerPedidoPorId((int)$pedidoId, $token);
        
        // 2. Obtenemos la lista de todos los estados posibles
        $estados = $this->estadoPedidoService->obtenerTodosLosEstados($token);

        // 3. Obtenemos la lista de usuarios con el rol de empleado (ID = 3)
        $empleados = $this->usuarioService->listarUsuarios($token, true, 3); 

        if (!$pedido) { $error_message = "No se pudo encontrar el pedido con ID " . htmlspecialchars($pedidoId); }

        // Pasamos todos los datos a la vista
        require_once __DIR__ . '/../vista/ver_pedido.php';
    }
    
    public function handleUpdateStatus() {
        requireLogin();
        $token = $_SESSION['jwt_token'];
        $pedidoId = (int)($_POST['id'] ?? 0);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pedidoId > 0) {
            
            $pedidoActual = $this->pedidoService->obtenerPedidoPorId($pedidoId, $token);
            
            if ($pedidoActual) {
                
                // Lógica mejorada para manejar el caso de "No Asignar"
                $usuIdEmpleado = $_POST['usuIdEmpleado'] ?? $pedidoActual['usuIdEmpleado'];
                if ($usuIdEmpleado === '') {
                    $usuIdEmpleado = null; // Convierte la cadena vacía a null para la base de datos
                }

                // Preparamos los datos para enviar a la API
                $requestData = [
                    'pedCodigo' => $pedidoActual['pedCodigo'],
                    'pedComentarios' => $pedidoActual['pedComentarios'],
                    'estId' => (int)($_POST['estId'] ?? $pedidoActual['estId']),
                    'perId' => $pedidoActual['perId'],
                    'usuId' => $usuIdEmpleado // Usamos nuestra variable segura que puede ser null
                ];
                
                $response = $this->pedidoService->actualizarPedido($pedidoId, $requestData, $token);

                if ($response['code'] === 200) {
                    $_SESSION['flash_message'] = ['type' => 'success', 'text' => 'El pedido ha sido actualizado.'];
                } else {
                    $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'Error al actualizar el pedido.'];
                }
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'text' => 'No se encontró el pedido para actualizar.'];
            }
        }
        
        header('Location: index.php?module=pedidos&action=showDetails&id=' . $pedidoId);
        exit();
    }
}