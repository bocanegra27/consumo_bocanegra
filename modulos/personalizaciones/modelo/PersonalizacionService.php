<?php
require_once __DIR__ . '/../../../core/ApiClient.php';

class PersonalizacionService {
    private $apiClient;

    public function __construct() {
        $this->apiClient = new ApiClient();
    }

    /**
     * Obtiene la lista de todas las personalizaciones desde la API.
     *
     * @param string $token El token JWT para autenticar la petición.
     * @return array|null La lista de personalizaciones o null si falla.
     */
    public function listarPersonalizaciones(string $token): ?array {
        $endpoint = '/personalizaciones';
        $response = $this->apiClient->request('GET', $endpoint, null, $token);

        if ($response['code'] === 200) {
            return $response['body'];
        }

        return null;
    }

        public function obtenerPersonalizacionPorId(int $id, string $token): ?array {
        $endpoint = '/personalizaciones/' . $id;
        $response = $this->apiClient->request('GET', $endpoint, null, $token);
        if ($response['code'] === 200) {
            return $response['body'];
        }
        return null;
    }
}