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