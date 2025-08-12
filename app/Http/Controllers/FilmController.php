<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Film.php';
require_once __DIR__ . '/../../models/ApiLog.php';

class FilmController {
    private $pdo;
    private $apiLog;
    private $filmModel;

    public function __construct() {
        $this->pdo = getPDO();
        $this->apiLog = new ApiLog($this->pdo);
        $this->filmModel = new Film($this->pdo, $this->apiLog);
    }

    public function index() {
        $films = $this->filmModel->getAllFilms();

        if (empty($films)) {
            http_response_code(500);
            echo "Erro ao buscar filmes da API.";
            exit;
        }

        require __DIR__ . '/../../views/films/index.php';
    }

    public function detail($id) {
        $id = (int) $id;

        if ($id <= 0) {
            http_response_code(400);
            echo "ID inválido.";
            exit;
        }

        $film = $this->filmModel->getFilmById($id);

        if (!$film) {
            http_response_code(404);
            echo "Filme não encontrado.";
            exit;
        }

        $idadeFilme = $this->calcularIdadeFilme($film['release_date'] ?? null);

      
        require __DIR__ . '/../../views/films/detail.php';
    }

    private function calcularIdadeFilme($dataLancamento) {
        $data1 = new DateTime($dataLancamento);
        $data2 = new DateTime('now');
        $intervalo = $data1->diff($data2);

        return sprintf(
            '%d anos, %d meses e %d dias',
            $intervalo->y,
            $intervalo->m,
            $intervalo->d
        );
    }
}

