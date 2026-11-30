<?php
declare(strict_types=1);
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/inc/conexao.php';
require_once __DIR__ . '/inc/biblioteca.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$login = is_string($_POST['usuario'] ?? null) ? trim($_POST['usuario']) : '';
$senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

if ($login === '' || $senha === '') {
    header('Location: login.php?erro=campos');
    exit;
}

try {
    $pdo = Conexao::conectar();

    $sql = "
        SELECT usuario_id, login, nome, senha
        FROM tb_usuarios
        WHERE login = :login
        AND ativo IS TRUE
        LIMIT 1
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':login', $login, PDO::PARAM_STR);
    $stmt->execute();
    $dadosUsuario = $stmt->fetch();

    $senhaValida = false;

    if ($dadosUsuario && is_string($dadosUsuario['senha'] ?? null)) {
        $senhaArmazenada = $dadosUsuario['senha'];
        $infoSenha = password_get_info($senhaArmazenada);

        // Hash reconhecido: password_verify; caso contrário, texto puro (compatibilidade).
        $senhaValida = $infoSenha['algoName'] !== 'unknown'
            ? password_verify($senha, $senhaArmazenada)
            : hash_equals($senhaArmazenada, $senha);
    }

    if (!$senhaValida) {
        header('Location: login.php?erro=login');
        exit;
    }

    // Evita fixação de sessão.
    session_regenerate_id(true);

    $_SESSION['usuario_id'] = (int) $dadosUsuario['usuario_id'];
    $_SESSION['login']      = $dadosUsuario['login'];
    $_SESSION['nome']       = $dadosUsuario['nome'];
    $_SESSION['logado']     = true;

    header('Location: principal.php');
    exit;
} catch (PDOException $erro) {
    error_log('Erro no login: ' . $erro->getMessage());
    header('Location: login.php?erro=sistema');
    exit;
}
