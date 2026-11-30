<?php
declare(strict_types=1);
require __DIR__ . '/../src/inicio.php';
exigirLogin(true);
$repo = repositorio();
if (texto($_GET, 'tipo') === 'codigo') {
    $id = max(0, (int) texto($_GET, 'id'));
    $codigo = strtoupper(texto($_GET, 'codigo'));
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['disponivel' => !$repo->codigoEmUso($codigo, $id)]);
    exit;
}
[$busca, $pagina] = filtros();
$lista = $repo->listar($busca, $pagina);
require __DIR__ . '/../views/lista.php';
