<?php
declare(strict_types=1);
require __DIR__ . '/../src/inicio.php';
exigirLogin();
$repo = repositorio();
[$busca, $pagina] = filtros();
$lista = $repo->listar($busca, $pagina);
$indicadores = $repo->indicadores();
$aviso = $_SESSION['aviso'] ?? '';
unset($_SESSION['aviso']);
tela('acervo', 'Acervo da livraria', compact('busca', 'lista', 'indicadores', 'aviso'));
