<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$raiz = dirname(__DIR__);
$arquivo = $raiz . '/config/local.php';
if (is_file($arquivo)) {
    echo "A instalação local já está configurada.\n";
    exit(0);
}

function perguntar(string $rotulo, string $padrao): string
{
    fwrite(STDOUT, "$rotulo [$padrao]: ");
    $resposta = trim((string) fgets(STDIN));
    return $resposta === '' ? $padrao : $resposta;
}

function senhaBanco(): string
{
    $ambiente = getenv('FOLIO_INSTALACAO_SENHA');
    if ($ambiente !== false) {
        return $ambiente;
    }
    if (PHP_OS_FAMILY === 'Windows') {
        fwrite(STDOUT, "Senha do banco (pressione Enter se estiver em branco): ");
        $comando = 'powershell.exe -NoProfile -Command "$s = Read-Host -AsSecureString; '
            . '[Console]::OutputEncoding = [Text.UTF8Encoding]::new($false); '
            . '[Console]::Write([Net.NetworkCredential]::new(\'\', $s).Password)"';
        return (string) shell_exec($comando);
    }
    return perguntar('Senha local do banco', '');
}

if (!extension_loaded('pdo_mysql') || !extension_loaded('mbstring')) {
    fwrite(STDERR, "Habilite pdo_mysql e mbstring no php.ini do PHP usado pelo projeto.\n");
    exit(1);
}
$porta = getenv('FOLIO_PORTA_DB') ?: perguntar('Porta do MySQL no XAMPP', '3306');
$admin = getenv('FOLIO_ADMIN_DB') ?: perguntar('Usuário que pode criar o banco local', 'root');
if (!ctype_digit($porta) || (int) $porta < 1 || (int) $porta > 65535) {
    fwrite(STDERR, "Porta inválida.\n");
    exit(1);
}

$pasta = dirname($arquivo);
if (!is_dir($pasta) && !mkdir($pasta, 0700, true)) {
    fwrite(STDERR, "Não foi possível criar a pasta config.\n");
    exit(1);
}
$trava = fopen($pasta . '/instalacao.lock', 'c');
if (!$trava || !flock($trava, LOCK_EX)) {
    fwrite(STDERR, "Não foi possível iniciar a configuração local.\n");
    exit(1);
}
if (is_file($arquivo)) {
    echo "A configuração já foi concluída.\n";
    exit(0);
}

$dsn = 'mysql:host=127.0.0.1;port=' . $porta . ';charset=utf8mb4';
$contaCriada = false;
$temporario = $arquivo . '.tmp';
try {
    $db = new PDO($dsn, $admin, senhaBanco(), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $db->exec(file_get_contents($raiz . '/banco/acervo.sql'));
    if (in_array('--exemplos', $argv, true) && (int) $db->query('SELECT COUNT(*) FROM folio_acervo.livros')->fetchColumn() === 0) {
        $db->exec(file_get_contents($raiz . '/banco/exemplos.sql'));
    }
    $usuario = 'folio_' . bin2hex(random_bytes(5));
    $senha = bin2hex(random_bytes(24));
    // Identidade e segredo são gerados localmente; a aplicação recebe acesso apenas à tabela de livros.
    $conta = $db->quote($usuario) . "@'localhost'";
    $db->exec('CREATE USER ' . $conta . ' IDENTIFIED BY ' . $db->quote($senha));
    $contaCriada = true;
    $db->exec('GRANT SELECT, INSERT, UPDATE, DELETE ON folio_acervo.livros TO ' . $conta);
    $dsnAplicacao = $dsn . ';dbname=folio_acervo';
    $verificar = new PDO($dsnAplicacao, $usuario, $senha);
    $verificar->query('SELECT id FROM livros LIMIT 1');
    $senhaGestor = bin2hex(random_bytes(8));
    $config = ['dsn' => $dsnAplicacao, 'usuario' => $usuario, 'senha' => $senha,
        'hash_gestor' => password_hash($senhaGestor, PASSWORD_DEFAULT)];
    $conteudo = "<?php\nreturn " . var_export($config, true) . ";\n";
    if (file_put_contents($temporario, $conteudo, LOCK_EX) === false || !rename($temporario, $arquivo)) {
        throw new RuntimeException('Falha ao salvar config/local.php.');
    }
    echo "\nConfiguração concluída. Guarde a senha exibida abaixo.\nUsuário do painel: gestor\nSenha do painel: $senhaGestor\n";
} catch (Throwable $erro) {
    if ($contaCriada && isset($db, $conta)) {
        $db->exec('DROP USER IF EXISTS ' . $conta);
    }
    if (is_file($temporario)) {
        unlink($temporario);
    }
    fwrite(STDERR, "Verifique se o MySQL está iniciado no XAMPP, se a porta e o usuário estão corretos e se a conta pode criar o banco e seus usuários.\n");
    fwrite(STDERR, 'Detalhe: ' . $erro->getMessage() . "\n");
    exit(1);
}
