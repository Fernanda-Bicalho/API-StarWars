-- Dump da base starwarsdb (exemplo simples)

CREATE DATABASE IF NOT EXISTS starwarsdb;
USE starwarsdb;

CREATE TABLE IF NOT EXISTS api_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  endpoint VARCHAR(255) NOT NULL,
  method VARCHAR(10) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Exemplo de dados
INSERT INTO api_logs (endpoint, method) VALUES
('/films', 'GET'),
('/films/1', 'GET'),
('/characters/1', 'GET');
