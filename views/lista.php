<?php if ($lista['itens']): ?>
<div class="rolagem">
<table>
    <caption class="sr">Livros encontrados, do cadastro mais recente para o mais antigo</caption>
    <thead><tr><th scope="col">Livro e autor</th><th scope="col">Código</th><th scope="col" class="num">Estoque</th><th scope="col" class="num">Preço</th><th scope="col"><span class="sr">Ações</span></th></tr></thead>
    <tbody>
    <?php foreach ($lista['itens'] as $item): ?>
    <tr>
        <td><div class="obra"><i aria-hidden="true" class="capa capa-<?= (int) $item['id'] % 4 ?>"></i>
            <div><strong><?= h($item['titulo']) ?></strong><small><?= h($item['autor']) ?></small></div></div></td>
        <td class="codigo"><?= h($item['codigo']) ?></td>
        <td class="num"><span class="<?= (int) $item['quantidade'] === 0 ? 'zerado' : '' ?>"><?= (int) $item['quantidade'] ?></span></td>
        <td class="num preco"><?= h(moeda($item['preco'])) ?></td>
        <td class="acao"><a href="livro.php?id=<?= (int) $item['id'] ?>" aria-label="Editar <?= h($item['titulo']) ?>">Editar</a></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php else: ?>
<div class="vazio"><strong><?= $busca !== '' ? 'Nenhum título encontrado' : 'Seu catálogo está vazio' ?></strong>
<p><?= $busca !== '' ? 'Experimente outra palavra do título.' : 'Cadastre o primeiro livro para começar.' ?></p></div>
<?php endif; ?>
<footer class="paginacao">
    <span data-contagem><?= (int) $lista['total'] ?> <?= (int) $lista['total'] === 1 ? 'título' : 'títulos' ?><?= $busca === '' ? ' no acervo' : ' na pesquisa' ?></span>
    <?php if ($lista['paginas'] > 1): ?>
    <nav aria-label="Páginas do catálogo">
        <?php if ($lista['pagina'] > 1): ?><a data-pagina href="index.php?<?= h(http_build_query(['q' => $busca, 'pagina' => $lista['pagina'] - 1])) ?>" aria-label="Página anterior">‹</a><?php endif; ?>
        <span>Página <?= (int) $lista['pagina'] ?> de <?= (int) $lista['paginas'] ?></span>
        <?php if ($lista['pagina'] < $lista['paginas']): ?><a data-pagina href="index.php?<?= h(http_build_query(['q' => $busca, 'pagina' => $lista['pagina'] + 1])) ?>" aria-label="Próxima página">›</a><?php endif; ?>
    </nav><?php endif; ?>
</footer>
