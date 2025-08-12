<?php
require_once __DIR__ . '/../../models/Character.php';

class CharacterController {
    private $characterModel;

    public function __construct() {
        $this->characterModel = new Character();
    }

    public function detail($id) {
        $id = (int) $id; 
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID inválido']);
            exit;
        }

        $character = $this->characterModel->getCharacterById($id);
        if (!$character) {
            http_response_code(404);
            echo json_encode(['error' => 'Personagem não encontrado']);
            exit;
        }

        
        if (!headers_sent()) {
            header('Content-Type: application/json');
        }
        echo json_encode($character, JSON_PRETTY_PRINT);
}

}