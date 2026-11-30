<?php
declare(strict_types=1);
require __DIR__ . '/../src/inicio.php';
if (!empty($_SESSION['gestor'])) {
    redirecionar('index.php');
}
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    conferirPost();
    $config = configuracao();
    $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';
    $senhaCorreta = password_verify($senha, $config['hash_gestor']);
    if (texto($_POST, 'usuario') === 'gestor' && $senhaCorreta) {
        session_regenerate_id(true);
        $_SESSION = ['gestor' => true];
        redirecionar('index.php');
    }
    http_response_code(401);
    $erro = 'Usuário ou senha incorretos.';
}
tela('entrar', 'Acesso do gestor', ['erro' => $erro]);
