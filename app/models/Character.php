<?php
class Character {
    private $apiBase = 'https://swapi-node.vercel.app';

    private function fetchFromApi(string $endpoint): ?array {
        $url = $this->apiBase . $endpoint;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // só para teste, cuidado em produção!
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch) || $httpCode !== 200) {
            curl_close($ch);
            return null;
        }

        curl_close($ch);

        return json_decode($response, true);
    }

    public function getCharacterById(int $id): ?array {
        return $this->fetchFromApi("/api/people/$id/");
    }
}
