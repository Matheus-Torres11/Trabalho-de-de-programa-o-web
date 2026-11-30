<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#203e36">
    <title><?= h($titulo) ?> · Fólio</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="assets/estilo.css">
    <script defer src="assets/acervo.js"></script>
</head>
<body>
<a class="pular" href="#conteudo">Pular para o conteúdo</a>
<?php if (!empty($_SESSION['gestor'])): ?>
<div class="estrutura">
    <aside class="lateral">
        <a class="marca" href="index.php" aria-label="Fólio, início"><i class="sinal" aria-hidden="true"></i>Fólio<span>.</span></a>
        <nav aria-label="Menu principal">
            <a href="index.php" <?= $vista === 'acervo' ? 'aria-current="page"' : '' ?>><i class="icone estante" aria-hidden="true"></i> Acervo</a>
            <a href="livro.php" <?= $vista === 'formulario' && empty($id) ? 'aria-current="page"' : '' ?>><span class="mais" aria-hidden="true">+</span> Novo livro</a>
        </nav>
        <form class="saida" method="post" action="sair.php"><input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><button type="submit">Sair da conta <span aria-hidden="true">↗</span></button></form>
    </aside>
    <main class="principal" id="conteudo">
        <?php require __DIR__ . '/' . $vista . '.php'; ?>
    </main>
</div>
<?php else: ?>
    <main class="acesso" id="conteudo">
        <div class="marca marca-escura"><i class="sinal" aria-hidden="true"></i>Fólio<span>.</span></div>
        <?php require __DIR__ . '/' . $vista . '.php'; ?>
    </main>
<?php endif; ?>
</body>
</html>
