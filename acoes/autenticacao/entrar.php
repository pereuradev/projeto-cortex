<?php
require_once dirname(__DIR__, 2) . '/config/caminhos.php';
// acoes/autenticacao/entrar.php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('paginas/autenticacao/login.php');
}

require_once dirname(__DIR__, 2) . '/config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verifica a senha hash criptografada
        if ($user && password_verify($senha, $user['senha'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            $_SESSION['user_tipo'] = $user['tipo']; // 'professor' ou 'aluno'

            // Redirecionamento com base no nível de acesso
            if ($user['tipo'] === 'professor') {
                header('Location: ' . url('paginas/professor/inicio.php'));
            } else {
                header('Location: ' . url('paginas/aluno/inicio.php'));
            }
            exit;
        } else {
            $_SESSION['login_erro'] = 'E-mail ou senha incorretos!';
            header('Location: ' . url('paginas/autenticacao/login.php'));
            exit;
        }
    } catch (PDOException $e) {
        $_SESSION['login_erro'] = 'Erro no sistema: ' . $e->getMessage();
        header('Location: ' . url('paginas/autenticacao/login.php'));
        exit;
    }
}
