<?php
// Criar pasta docs
if (!is_dir(__DIR__ . '/docs')) {
    mkdir(__DIR__ . '/docs', 0755, true);
}

// Criar INSTALL.md
file_put_contents(__DIR__ . '/docs/INSTALL.md', <<<MARKDOWN
# Instruções de Instalação

### Requisitos
- Docker e Docker Compose instalados
- Porta 8081 livre na sua máquina
- Acesso à internet para baixar imagens Docker

### Passos para rodar o projeto

1. Clone este repositório ou baixe os arquivos.
2. Navegue até a raiz do projeto no terminal.
3. Execute o comando para subir os containers:

   \`\`\`bash
   docker-compose up -d --build
   \`\`\`

4. Aguarde até que os containers estejam rodando:
   - API PHP estará acessível em: [http://localhost:8081](http://localhost:8081)
   - Banco de dados MySQL estará rodando na porta 3306

5. Caso precise restaurar o banco (opcional), importe o arquivo \`dump_starwarsdb.sql\` no MySQL.

---

### Configuração

- As credenciais do banco são definidas no arquivo \`docker-compose.yml\` e \`app/config/database.php\`:
  - Usuário: root
  - Senha: lineker17
  - Banco: starwarsdb

- O código PHP está mapeado na pasta \`/var/www/html\` dentro do container web.

---

### Acessando a API

Você pode acessar endpoints como:

- Listar filmes: \`http://localhost:8081/index.php?action=index\`
- Detalhe do filme: \`http://localhost:8081/index.php?action=detail&id=1\`
- Detalhe do personagem: \`http://localhost:8081/index.php?action=characters_detail&id=1\`

---

### Parar a aplicação

\`\`\`bash
docker-compose down
\`\`\`

---

### Observações

- Caso altere arquivos PHP, eles recarregarão automaticamente pois o volume está mapeado.
- Para acessar o banco fora do container, use \`localhost:3306\` com usuário e senha acima.
MARKDOWN
);

// Criar API_DOCUMENTATION.md
file_put_contents(__DIR__ . '/docs/API_DOCUMENTATION.md', <<<MARKDOWN
# Documentação da API Star Wars

Esta API fornece dados sobre filmes e personagens do universo Star Wars, consumindo a API SWAPI por trás e armazenando logs de acesso.

---

## Endpoints

### Listar Filmes

- **URL:** \`/index.php?action=index\`
- **Método:** GET
- **Descrição:** Retorna a lista dos filmes Star Wars.
- **Resposta:** HTML com a lista de filmes.

### Detalhar Filme

- **URL:** \`/index.php?action=detail&id={id}\`
- **Método:** GET
- **Parâmetros:**
  - \`id\` (int, obrigatório): ID do filme.
- **Descrição:** Retorna detalhes do filme especificado, incluindo personagens.
- **Resposta:** HTML com detalhes do filme.

### Detalhar Personagem

- **URL:** \`/index.php?action=characters_detail&id={id}\`
- **Método:** GET
- **Parâmetros:**
  - \`id\` (int, obrigatório): ID do personagem.
- **Descrição:** Retorna detalhes do personagem especificado.
- **Resposta:** JSON com dados do personagem.

---

## Logs de API

Todas as requisições feitas aos endpoints são registradas na tabela \`api_logs\` com endpoint e método HTTP.

---

## Exemplo de chamada (usando curl)

\`\`\`bash
curl "http://localhost:8081/index.php?action=detail&id=1"
\`\`\`

---

## Erros comuns

- **400 Bad Request:** Parâmetros ausentes ou inválidos.
- **404 Not Found:** Filme ou personagem não encontrado.
- **500 Internal Server Error:** Erro no servidor, verifique logs.

---

## Tecnologias usadas

- PHP 7.4
- MySQL 8.0
- Docker
- Bootstrap 5 (front-end)
MARKDOWN
);

// Criar CHANGELOG.md
file_put_contents(__DIR__ . '/docs/CHANGELOG.md', <<<MARKDOWN
# Changelog / Lista de Melhorias Aplicadas

## Versão Inicial

- Implementação do backend PHP puro com arquitetura MVC simples.
- Integração com API externa SWAPI para filmes e personagens.
- Registro de logs de acesso em banco de dados MySQL.
- Uso de PDO para conexão segura ao banco.
- Dockerização da aplicação com PHP + Apache + MySQL.
- Front-end responsivo usando Bootstrap 5.
- Página principal listando filmes com carrossel animado.
- Página de detalhes do filme com dados completos e lista de personagens.
- Página para detalhar personagens via API externa.
- Tratamento básico de erros e validação de parâmetros.
- Arquitetura simples para fácil entendimento e manutenção.

---

## Possíveis melhorias futuras

- Implementar URLs amigáveis com roteamento via .htaccess.
- Cache dos dados da API para melhorar performance.
- Implementar autenticação para API.
- Adicionar testes automatizados.
- Melhorar UI com mais animações e filtros.
- Documentação Swagger para a API.
MARKDOWN
);

// Criar dump da base starwarsdb (exemplo básico)

$dump = <<<SQL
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

SQL;

file_put_contents(__DIR__ . '/dump_starwarsdb.sql', $dump);

echo "Arquivos criados com sucesso na pasta 'docs' e arquivo dump_starwarsdb.sql na raiz do projeto.\n";
