# Córtex

Projeto de quizzes em PHP organizado por responsabilidade.

## Estrutura

- `index.php`: ponto de entrada; direciona cada usuário para a área correta.
- `paginas/autenticacao`: login, cadastro e recuperação de senha.
- `paginas/professor`: painel e recursos do professor.
- `paginas/aluno`: painel, quizzes e histórico do aluno.
- `acoes/autenticacao`: processamento de login, cadastro, logout e senha.
- `acoes/quizzes`: criação, atualização e exclusão de quizzes.
- `config`: caminhos da aplicação e conexão com o banco.
- `includes`: funções auxiliares compartilhadas.
- `assets`: estilos, JavaScript e imagens.
- `vendor`: dependências instaladas pelo Composer.

## Acesso

No ambiente atual, abra `http://localhost:8080/projeto-26-05/`.
Se a porta do Apache mudar, use a porta configurada no XAMPP.
O caminho-base é detectado automaticamente a partir do `DOCUMENT_ROOT`.
