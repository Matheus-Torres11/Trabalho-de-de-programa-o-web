<a class="voltar" href="index.php">← Voltar ao acervo</a>
<header class="cabecalho"><div><h1><?= h($titulo) ?></h1><p>Identificação da obra e dados de estoque.</p></div></header>
<?php if ($erros): ?><p class="alerta erro" role="alert">Confira os campos indicados antes de salvar.</p><?php endif; ?>
<form class="ficha" id="form-livro" method="post" action="livro.php<?= $id ? '?id=' . $id : '' ?>" data-id="<?= $id ?>">
    <input type="hidden" name="csrf" value="<?= h(csrf()) ?>"><input type="hidden" name="versao" value="<?= $versao ?>">
    <fieldset><legend>Dados da obra</legend>
        <div class="grade">
        <?php foreach (['titulo' => ['Título', 160], 'autor' => ['Autor ou autora', 120]] as $campo => [$rotulo, $max]): ?>
        <div class="campo"><label for="<?= $campo ?>"><?= $rotulo ?></label>
            <input id="<?= $campo ?>" name="<?= $campo ?>" required maxlength="<?= $max ?>" value="<?= h($livro[$campo]) ?>" aria-describedby="erro-<?= $campo ?>" <?= isset($erros[$campo]) ? 'aria-invalid="true"' : '' ?>>
            <small class="ajuda-erro" id="erro-<?= $campo ?>"><?= h($erros[$campo] ?? '') ?></small></div>
        <?php endforeach; ?>
        <div class="campo"><label for="codigo">Código de acervo</label>
            <input id="codigo" name="codigo" required maxlength="20" minlength="3" placeholder="Ex. FL-0007" value="<?= h($livro['codigo']) ?>" aria-describedby="estado-codigo" <?= isset($erros['codigo']) ? 'aria-invalid="true"' : '' ?>>
            <small class="ajuda-erro" id="estado-codigo" aria-live="polite"><?= h($erros['codigo'] ?? '') ?></small></div>
        <div class="campo"><label for="categoria">Gênero</label><select id="categoria" name="categoria" required aria-describedby="erro-categoria" <?= isset($erros['categoria']) ? 'aria-invalid="true"' : '' ?>>
            <option value="">Selecione</option>
            <?php foreach (Livro::CATEGORIAS as $opcao): ?><option <?= $livro['categoria'] === $opcao ? 'selected' : '' ?>><?= h($opcao) ?></option><?php endforeach; ?>
        </select><small class="ajuda-erro" id="erro-categoria"><?= h($erros['categoria'] ?? '') ?></small></div>
        </div>
    </fieldset>
    <fieldset><legend>Estoque e preço</legend><div class="grade">
        <div class="campo"><label for="quantidade">Quantidade de exemplares</label>
        <input type="number" id="quantidade" name="quantidade" min="0" max="99999" step="1" required value="<?= h($livro['quantidade']) ?>" aria-describedby="erro-quantidade" <?= isset($erros['quantidade']) ? 'aria-invalid="true"' : '' ?>>
        <small class="ajuda-erro" id="erro-quantidade"><?= h($erros['quantidade'] ?? '') ?></small></div>
        <div class="campo"><label for="preco">Preço unitário (R$)</label>
        <input id="preco" name="preco" inputmode="decimal" maxlength="10" placeholder="0,00" required value="<?= h(str_replace('.', ',', (string) $livro['preco'])) ?>" aria-describedby="erro-preco" <?= isset($erros['preco']) ? 'aria-invalid="true"' : '' ?>>
        <small class="ajuda-erro" id="erro-preco"><?= h($erros['preco'] ?? '') ?></small></div>
    </div></fieldset>
    <div class="rodape-form"><?php if ($id): ?><a class="link-perigo" href="excluir.php?id=<?= $id ?>">Excluir livro</a><?php endif; ?>
        <a class="botao secundario" href="index.php">Cancelar</a><button class="botao primario" type="submit"><?= $id ? 'Salvar alterações' : 'Cadastrar livro' ?></button></div>
</form>
