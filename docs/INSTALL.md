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