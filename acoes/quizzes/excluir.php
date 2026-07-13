<?php
require_once dirname(__DIR__, 2) . '/config/caminhos.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_quiz'])) {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'professor') {
        header('Location: ' . url('paginas/autenticacao/login.php'));
        exit;
    }

    require_once dirname(__DIR__, 2) . '/config/conexao.php';

    $idQuiz = $_POST['id_quiz'];
    $idProfessor = $_SESSION['user_id'];

    try {
        // Garante que o professor só apaga o SEU PRÓPRIO quiz
        $sql = "DELETE FROM quizzes WHERE id = ? AND id_professor = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idQuiz, $idProfessor]);

        header('Location: ' . url('paginas/professor/quizzes-criados.php'));
        exit;
    } catch (Exception $e) {
        die("Erro ao excluir quiz: " . $e->getMessage());
    }
} else {
    header('Location: ' . url('paginas/professor/quizzes-criados.php'));
    exit;
}
?>
