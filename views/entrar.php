<form class="ficha caixa" method="post" action="entrar.php">
    <h1>Acesso do gestor</h1><p>Entre para gerenciar o acervo da livraria.</p>
    <?php if ($erro): ?><p class="alerta erro" role="alert"><?= h($erro) ?></p><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= h(csrf()) ?>">
    <div class="campo"><label for="usuario">Usuário</label><input name="usuario" id="usuario" required autocomplete="username"></div>
    <div class="campo"><label for="senha">Senha</label><input name="senha" id="senha" type="password" required autocomplete="current-password"></div>
    <button class="botao primario" type="submit">Entrar</button>
</form>
