<?php
require_once __DIR__ . '/../../../core/ApiClient.php';

class ContactoService {
    private $apiClient;

    public function __construct() {
        $this->apiClient = new ApiClient();
    }

    /**
     * Obtiene la lista de todos los mensajes de contacto desde la API.
     *
     * @param string $token El token JWT para autenticar la petición.
     * @return array|null La lista de mensajes o null si falla.
     */
    public function listarContactos(string $token): ?array {
        $endpoint = '/contactos';
        $response = $this->apiClient->request('GET', $endpoint, null, $token);

        if ($response['code'] === 200) {
            return $response['body'];
        }

        return null;
    }

    public function obtenerContactoPorId(int $id, string $token): ?array {
        $endpoint = '/contactos/' . $id;
        $response = $this->apiClient->request('GET', $endpoint, null, $token);
        if ($response['code'] === 200) {
            return $response['body'];
        }
        return null;
    }

    public function actualizarContacto(int $id, array $data, string $token): array {
        $endpoint = '/contactos/' . $id;
        return $this->apiClient->request('PUT', $endpoint, $data, $token);
    }
}