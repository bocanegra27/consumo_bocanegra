<?php
require_once __DIR__ . '/../../../core/ApiClient.php';

class EstadoPedidoService {
    private $apiClient;

    public function __construct() {
        $this->apiClient = new ApiClient();
    }

    /**
     * Obtiene la lista de todos los estados de pedido desde la API.
     *
     * @param string $token El token JWT para autenticar la petición.
     * @return array|null La lista de estados o null si falla.
     */
    public function obtenerTodosLosEstados(string $token): ?array {
        $endpoint = '/estados-pedido';
        $response = $this->apiClient->request('GET', $endpoint, null, $token);

        if ($response['code'] === 200) {
            return $response['body'];
        }

        return null;
    }
}