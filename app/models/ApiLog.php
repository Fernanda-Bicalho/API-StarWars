<?php
class ApiLog {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function log($endpoint, $method) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO api_logs (endpoint, method) VALUES (?, ?)");
            $stmt->execute([$endpoint, $method]);
        } catch (\PDOException $e) {
           
            error_log("Erro ao registrar log da API: " . $e);
        }
}

}