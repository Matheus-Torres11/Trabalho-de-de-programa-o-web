<?php
declare(strict_types=1);

require_once __DIR__ . '/Livro.php';
require_once __DIR__ . '/RepositorioLivros.php';

ini_set('display_errors', '0');
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
session_name('folio_sessao');
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();

function texto(array $dados, string $campo): string
{
    return isset($dados[$campo]) && is_string($dados[$campo]) ? trim($dados[$campo]) : '';
}

function h(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function moeda(mixed $valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function redirecionar(string $destino): never
{
    header('Location: ' . $destino, true, 303);
    exit;
}

function tela(string $vista, string $titulo, array $dados = []): void
{
    extract($dados, EXTR_SKIP);
    require __DIR__ . '/../views/layout.php';
}

function falha(int $status, string $mensagem): never
{
    http_response_code($status);
    tela('mensagem', 'Aviso', ['mensagem' => $mensagem]);
    exit;
}

set_exception_handler(function (Throwable $erro): void {
    error_log('Folio: ' . $erro->getMessage());
    falha(503, 'O acervo está temporariamente indisponível. Confira se o banco de dados está em execução.');
});

function configuracao(): array
{
    $arquivo = __DIR__ . '/../config/local.php';
    if (!is_file($arquivo)) {
        falha(503, 'Configure o projeto executando INICIAR.cmd na pasta do código.');
    }
    return require $arquivo;
}

function repositorio(): RepositorioLivros
{
    $config = configuracao();
    $pdo = new PDO($config['dsn'], $config['usuario'], $config['senha'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return new RepositorioLivros($pdo);
}

function exigirLogin(bool $consulta = false): void
{
    if (!empty($_SESSION['gestor'])) {
        return;
    }
    if ($consulta) {
        http_response_code(401);
        exit;
    }
    redirecionar('entrar.php');
}

function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function conferirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        falha(405, 'Esta operação exige o envio de um formulário.');
    }
    if (!hash_equals(csrf(), texto($_POST, 'csrf'))) {
        falha(403, 'A sessão do formulário expirou. Volte ao acervo e abra o formulário novamente.');
    }
}

function filtros(): array
{
    return [mb_substr(texto($_GET, 'q'), 0, 160), max(1, (int) texto($_GET, 'pagina'))];
}

function registro(RepositorioLivros $repo): array
{
    $id = filter_var(texto($_GET, 'id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $livro = $id ? $repo->obter($id) : null;
    if (!$livro) {
        falha(404, 'Este livro não foi encontrado. Ele pode ter sido excluído.');
    }
    return $livro;
}
