<?php
declare(strict_types=1);
require __DIR__ . '/../src/inicio.php';
conferirPost();
$_SESSION = [];
$cookie = session_get_cookie_params();
setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $cookie['path'], 'domain' => $cookie['domain'],
    'secure' => $cookie['secure'], 'httponly' => true, 'samesite' => 'Lax']);
session_destroy();
redirecionar('entrar.php');
