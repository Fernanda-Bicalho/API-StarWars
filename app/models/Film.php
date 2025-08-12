<?php
class Film {
    private $pdo;
    private $apiLog;

    private $apiBase = 'https://swapi-node.vercel.app/api';

    public function __construct($pdo, $apiLog) {
        $this->pdo = $pdo;
        $this->apiLog = $apiLog;
    }

    public function getAllFilms() {
        $endpoint = '/films';
        $this->apiLog->log($endpoint, 'GET');

        $url = $this->apiBase . $endpoint;
        $response = $this->makeRequest($url);

        if (!$response || empty($response['results'])) {
            return [];
        }

    
        return array_map(fn($item) => $item['fields'] ?? [], $response['results']);
    }

    public function getFilmById($id) {
        $endpoint = "/films/{$id}";
        $this->apiLog->log($endpoint, 'GET');
    
        $url = $this->apiBase . $endpoint;
        $response = $this->makeRequest($url);
    
        if (!$response || empty($response['fields'])) {
            return null;
        }
    
        $film = $response['fields'];

        $film['character_names'] = [];
    
        if (!empty($film['characters']) && is_array($film['characters'])) {
            foreach ($film['characters'] as $charUrl) {
                $fullUrl = 'https://swapi-node.vercel.app' . $charUrl;
                $charData = $this->makeRequest($fullUrl);
    
                if ($charData) {
                    if (!empty($charData['name'])) {
                        $film['character_names'][] = $charData['name'];
                    } elseif (!empty($charData['fields']['name'])) {
                        $film['character_names'][] = $charData['fields']['name'];
                    }
                }
            }
        }
    
        return $film;
    }
    

    private function makeRequest($url) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $result = curl_exec($ch);

        if (curl_errno($ch)) {
            curl_close($ch);
            return null;
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return null;
        }

        return json_decode($result, true);
    }
}
