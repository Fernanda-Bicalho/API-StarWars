
<?php
require_once __DIR__ . '/Http/Controllers/FilmController.php';

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'detail':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller = new FilmController();
            $controller->detail($id);
        } else {
            echo "ID do filme não informado";
        }
        break;

    case 'characters_detail':
        $id = $_GET['id'] ?? null;
        if ($id) {
            require_once __DIR__ . '/Http/Controllers/CharacterController.php';
            $controller = new CharacterController();
            $controller->detail($id);
        } else {
            echo "ID do personagem não informado";
        }
        break;

    case 'index':
    default:
        $controller = new FilmController();
        $controller->index();
        break;
}
