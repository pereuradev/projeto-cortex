<?php
require_once dirname(__DIR__, 2) . '/config/caminhos.php';
// acoes/autenticacao/sair.php - Limpa a sessão de forma segura
session_start();
$_SESSION = array();

if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();
header('Location: ' . url('paginas/autenticacao/login.php'));
exit;
?>