<?php
declare(strict_types=1);
require __DIR__ . '/../src/inicio.php';
exigirLogin();
$repo = repositorio();
$atual = array_key_exists('id', $_GET) ? registro($repo) : null;
$id = (int) ($atual['id'] ?? 0);
$versao = (int) ($atual['versao'] ?? 0);
$livro = $atual ?? Livro::VAZIO;
$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    conferirPost();
    $livro = Livro::ler($_POST);
    $versao = (int) texto($_POST, 'versao');
    $erros = Livro::validar($livro);
    if (!$erros && $repo->codigoEmUso($livro['codigo'], $id)) {
        $erros['codigo'] = 'Este código já identifica outro livro.';
    }
    if (!$erros) {
        try {
            if ($id === 0) {
                $repo->criar($livro);
            } elseif (!$repo->atualizar($id, $versao, $livro)) {
                falha(409, 'Este registro mudou desde que você o abriu. Consulte os dados atuais antes de editar novamente.');
            }
            $_SESSION['aviso'] = $id ? 'Alterações salvas.' : 'Livro cadastrado com sucesso.';
            redirecionar('index.php');
        } catch (PDOException $erro) {
            if ((int) ($erro->errorInfo[1] ?? 0) !== 1062) {
                throw $erro;
            }
            $erros['codigo'] = 'Este código já identifica outro livro.';
        }
    }
    http_response_code(422);
}
tela('formulario', $id ? 'Editar livro' : 'Novo livro', compact('id', 'versao', 'livro', 'erros'));
