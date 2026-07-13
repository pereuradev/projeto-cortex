<?php

require_once __DIR__ . '/config/caminhos.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (($_SESSION['user_tipo'] ?? null) === 'professor') {
    redirecionar('paginas/professor/inicio.php');
}

if (($_SESSION['user_tipo'] ?? null) === 'aluno') {
    redirecionar('paginas/aluno/inicio.php');
}

redirecionar('paginas/autenticacao/login.php');
