<a class="voltar" href="livro.php?id=<?= (int) $livro['id'] ?>">← Voltar ao livro</a>
<header class="cabecalho"><div><h1>Excluir livro</h1></div></header>
<form class="ficha caixa" method="post" action="excluir.php?id=<?= (int) $livro['id'] ?>">
    <p>Excluir <strong><?= h($livro['titulo']) ?></strong> (<?= h($livro['codigo']) ?>) e seus <?= (int) $livro['quantidade'] ?> exemplares do acervo?</p>
    <input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><input type="hidden" name="versao" value="<?= (int) $livro['versao'] ?>">
    <div class="rodape-form"><a class="botao secundario" href="livro.php?id=<?= (int) $livro['id'] ?>">Cancelar</a>
    <button class="botao perigo" type="submit">Confirmar exclusão</button></div>
</form>
