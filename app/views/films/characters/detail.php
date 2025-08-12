<?php
require_once __DIR__ . '/Http/Controllers/FilmController.php';

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'detail':
        $id = $_GET['id'] ?? null;
        if ($id !== null && is_numeric($id) && (int)$id > 0) {
            $controller = new FilmController();
            $controller->detail((int)$id);
        } else {
            echo "ID do filme inválido ou não informado";
        }
        break;

    case 'characters_detail':
        $id = $_GET['id'] ?? null;
        if ($id !== null && is_numeric($id) && (int)$id > 0) {
            require_once __DIR__ . '/Http/Controllers/CharacterController.php';
            $controller = new CharacterController();
            $controller->detail((int)$id);
        } else {
            echo "ID do personagem inválido ou não informado";
        }
        break;

    case 'index':
    default:
        $controller = new FilmController();
        $controller->index();
        break;
}
