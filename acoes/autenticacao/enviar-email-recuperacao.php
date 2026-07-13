<?php
require_once dirname(__DIR__, 2) . '/config/caminhos.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function exibirAlertaERedirecionar(string $mensagem, string $destino): void
{
    $mensagemJs = json_encode($mensagem, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $destinoJs = json_encode(url($destino), JSON_UNESCAPED_SLASHES);

    echo "<script>alert({$mensagemJs}); window.location.href={$destinoJs};</script>";
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . url('paginas/autenticacao/esqueci-senha.php'));
    exit;
}

require dirname(__DIR__, 2) . '/vendor/autoload.php';
require_once dirname(__DIR__, 2) . '/config/conexao.php';

$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);

if (!$email) {
    exibirAlertaERedirecionar('Informe um e-mail valido.', 'paginas/autenticacao/esqueci-senha.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, nome FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        exibirAlertaERedirecionar('E-mail nao encontrado!', 'paginas/autenticacao/esqueci-senha.php');
        exit;
    }

    $token = bin2hex(random_bytes(32));
    $stmt = $pdo->prepare("UPDATE usuarios SET token = ? WHERE id = ?");
    $stmt->execute([$token, $usuario['id']]);

    $link = urlAbsoluta('paginas/autenticacao/redefinir-senha.php') . '?token=' . urlencode($token);

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = getenv('CORTEX_SMTP_USER') ?: '';
    $mail->Password   = getenv('CORTEX_SMTP_PASS') ?: '';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom($mail->Username, 'Cortex');
    $mail->addAddress($email, $usuario['nome'] ?? '');

    $mail->isHTML(true);
    $mail->Subject = 'Recuperacao de senha - Cortex';
    $mail->Body    = "
        <h2>Recuperacao de senha</h2>
        <p>Recebemos uma solicitacao para redefinir sua senha.</p>
        <p>Clique no link abaixo para criar uma nova senha:</p>
        <p><a href='{$link}'>{$link}</a></p>
        <p>Se voce nao solicitou isso, ignore este e-mail.</p>
    ";

    $mail->send();

    exibirAlertaERedirecionar('E-mail enviado com sucesso!', 'paginas/autenticacao/login.php');
} catch (Exception $e) {
    exibirAlertaERedirecionar(
        'Nao foi possivel enviar o e-mail agora. Tente novamente.',
        'paginas/autenticacao/esqueci-senha.php'
    );
}
