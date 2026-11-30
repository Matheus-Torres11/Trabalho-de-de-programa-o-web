<?php
declare(strict_types=1);
require __DIR__ . '/../src/inicio.php';
exigirLogin();
$repo = repositorio();
$livro = registro($repo);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    conferirPost();
    if (!$repo->excluir((int) $livro['id'], (int) texto($_POST, 'versao'))) {
        falha(409, 'O registro mudou desde a confirmação. Confira a versão atual antes de excluir.');
    }
    $_SESSION['aviso'] = 'Livro excluído do acervo.';
    redirecionar('index.php');
}
tela('excluir', 'Excluir livro', compact('livro'));
