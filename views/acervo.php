<header class="cabecalho"><div><h1>Acervo da livraria</h1><p>Estoque e catálogo de títulos.</p></div>
    <a class="botao primario" href="livro.php"><span aria-hidden="true">+</span> Cadastrar livro</a>
</header>
<?php if ($aviso): ?><p class="alerta sucesso" role="status"><?= h($aviso) ?></p><?php endif; ?>
<section class="indicadores" aria-label="Indicadores de todo o acervo">
    <article class="metrica"><h2>Títulos cadastrados</h2><strong><?= number_format((int) $indicadores['titulos'], 0, ',', '.') ?></strong></article>
    <article class="metrica"><h2>Exemplares em estoque</h2><strong><?= number_format((int) $indicadores['exemplares'], 0, ',', '.') ?></strong></article>
    <article class="metrica destaque"><h2>Valor do acervo</h2><strong><?= h(moeda($indicadores['valor'])) ?></strong></article>
</section>
<section class="catalogo" aria-labelledby="titulo-lista">
    <div class="topo-lista"><h2 id="titulo-lista">Catálogo</h2>
        <form class="busca" id="busca" action="index.php" method="get" role="search">
            <label class="sr" for="termo">Pesquisar por título</label>
            <input id="termo" name="q" type="search" maxlength="160" placeholder="Pesquisar por título" value="<?= h($busca) ?>">
            <button type="submit" aria-label="Pesquisar"><i class="lupa" aria-hidden="true"></i></button>
        </form>
    </div>
    <p id="estado-busca" class="sr" role="status"></p>
    <div id="resultados"><?php require __DIR__ . '/lista.php'; ?></div>
</section>
