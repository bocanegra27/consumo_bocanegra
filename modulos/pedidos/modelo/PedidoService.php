<?php
require_once __DIR__ . '/../../../core/ApiClient.php';

class PedidoService {
    private $apiClient;

    public function __construct() {
        $this->apiClient = new ApiClient();
    }

    public function listarPedidos(string $token): ?array {
        $endpoint = '/pedidos';
        $response = $this->apiClient->request('GET', $endpoint, null, $token);
        if ($response['code'] === 200) {
            return $response['body'];
        }
        return null;
    }

    public function obtenerPedidoPorId(int $id, string $token): ?array {
        $endpoint = '/pedidos/' . $id;
        $response = $this->apiClient->request('GET', $endpoint, null, $token);
        if ($response['code'] === 200) {
            return $response['body'];
        }
        return null;
    }

    // --- NUEVO MÉTODO ---
    /**
     * Actualiza un pedido existente en la API.
     *
     * @param int $id El ID del pedido a actualizar.
     * @param array $pedidoData Los datos del pedido a enviar (deben coincidir con PedidoRequestDTO).
     * @param string $token El token JWT para la autenticación.
     * @return array La respuesta completa de la API.
     */
    public function actualizarPedido(int $id, array $pedidoData, string $token): array {
        $endpoint = '/pedidos/' . $id;
        return $this->apiClient->request('PUT', $endpoint, $pedidoData, $token);
    }
}