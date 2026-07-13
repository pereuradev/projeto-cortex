<?php

declare(strict_types=1);

$raizProjeto = realpath(dirname(__DIR__)) ?: dirname(__DIR__);
$baseUrlConfigurada = trim((string) getenv('CORTEX_BASE_URL'));

if ($baseUrlConfigurada !== '') {
    $baseUrl = '/' . trim($baseUrlConfigurada, '/');
} else {
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT'])
        ? realpath((string) $_SERVER['DOCUMENT_ROOT'])
        : false;

    if ($documentRoot && str_starts_with(strtolower($raizProjeto), strtolower($documentRoot))) {
        $caminhoRelativo = substr($raizProjeto, strlen($documentRoot));
        $baseUrl = '/' . trim(str_replace('\\', '/', $caminhoRelativo), '/');
    } else {
        $baseUrl = '/' . basename($raizProjeto);
    }
}

define('CORTEX_BASE_URL', $baseUrl === '/' ? '' : rtrim($baseUrl, '/'));

function url(string $caminho = ''): string
{
    $caminho = ltrim($caminho, '/');

    return CORTEX_BASE_URL . ($caminho !== '' ? '/' . $caminho : '');
}

function urlAbsoluta(string $caminho = ''): string
{
    $httpsAtivo = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== '' && $_SERVER['HTTPS'] !== 'off';
    $protocolo = $httpsAtivo ? 'https' : 'http';
    $host = preg_replace('/[^a-zA-Z0-9.\-:\[\]]/', '', (string) ($_SERVER['HTTP_HOST'] ?? 'localhost'));

    return $protocolo . '://' . ($host ?: 'localhost') . url($caminho);
}

function redirecionar(string $caminho): void
{
    header('Location: ' . url($caminho));
    exit;
}
