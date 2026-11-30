<?php
session_start();
require_once __DIR__ . '/inc/conexao.php';
require_once __DIR__ . '/inc/biblioteca.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim((string)($_POST['nome'] ?? ''));
    $cpf   = trim((string)($_POST['cpf'] ?? ''));
    $nasc  = (string)($_POST['nascimento'] ?? '');
    $email = trim((string)($_POST['email'] ?? ''));
    $s1    = (string)($_POST['senha'] ?? '');
    $s2    = (string)($_POST['confirmar-senha'] ?? '');

    if ($nome === '' || $cpf === '' || $nasc === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Preencha todos os campos corretamente.';
    } elseif (strlen($s1) < 6 || $s1 !== $s2) {
        $erro = 'As senhas devem coincidir e ter ao menos 6 caracteres.';
    } else {
        try {
            $pdo = Conexao::conectar();
            $st = $pdo->prepare('SELECT 1 FROM tb_usuarios WHERE login = :e OR cpf = :c');
            $st->execute([':e' => $email, ':c' => $cpf]);
            if ($st->fetch()) {
                $erro = 'E-mail ou CPF já cadastrado.';
            } else {
                $st = $pdo->prepare('INSERT INTO tb_usuarios (nome, cpf, email, nascimento, login, senha)
                                     VALUES (:n, :c, :e, :d, :e, :s)');
                $st->execute([':n' => $nome, ':c' => $cpf, ':e' => $email, ':d' => $nasc,
                              ':s' => password_hash($s1, PASSWORD_DEFAULT)]);
                alert('Cadastro realizado com sucesso!');
                echo "<script>location.href='login.php';</script>";
                exit;
            }
        } catch (PDOException $e) {
            error_log('Erro no cadastro: ' . $e->getMessage());
            $erro = 'Erro ao salvar. Tente novamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro | RoomConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container min-vh-100 d-flex align-items-center py-5">
 <div class="row w-100 justify-content-center"><div class="col-12 col-md-9 col-lg-7 col-xl-6">
  <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
    <div class="text-center mb-4">
        <i class="bi bi-person-plus-fill fs-1 text-primary"></i>
        <h1 class="h3 mt-3 mb-1">Criar uma conta</h1>
        <p class="text-secondary mb-0">Preencha os dados para realizar seu cadastro</p>
    </div>
    <?php if ($erro): ?><div class="alert alert-danger"><?= h($erro) ?></div><?php endif; ?>
    <form method="post">
      <div class="row">
        <div class="col-12 mb-3"><label class="form-label" for="nome">Nome completo</label>
          <input type="text" class="form-control" id="nome" name="nome" value="<?= h($_POST['nome'] ?? '') ?>" required></div>
        <div class="col-12 col-md-6 mb-3"><label class="form-label" for="cpf">CPF</label>
          <input type="text" class="form-control" id="cpf" name="cpf" placeholder="000.000.000-00" maxlength="14" value="<?= h($_POST['cpf'] ?? '') ?>" required></div>
        <div class="col-12 col-md-6 mb-3"><label class="form-label" for="nascimento">Data de nascimento</label>
          <input type="date" class="form-control" id="nascimento" name="nascimento" value="<?= h($_POST['nascimento'] ?? '') ?>" required></div>
        <div class="col-12 mb-3"><label class="form-label" for="email">E-mail (será seu usuário)</label>
          <input type="email" class="form-control" id="email" name="email" value="<?= h($_POST['email'] ?? '') ?>" required></div>
        <div class="col-12 col-md-6 mb-3"><label class="form-label" for="senha">Senha</label>
          <input type="password" class="form-control" id="senha" name="senha" minlength="6" required></div>
        <div class="col-12 col-md-6 mb-3"><label class="form-label" for="confirmar-senha">Confirmar senha</label>
          <input type="password" class="form-control" id="confirmar-senha" name="confirmar-senha" minlength="6" required></div>
      </div>
      <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" id="termos" required>
        <label class="form-check-label" for="termos">Declaro que li e aceito os Termos de Uso e a Política de Privacidade.</label>
      </div>
      <button type="submit" class="btn btn-primary w-100"><i class="bi bi-person-check me-2"></i>Criar conta</button>
    </form>
    <p class="text-center text-secondary small mt-4 mb-0">Já possui uma conta? <a href="login.php" class="text-decoration-none">Entrar</a></p>
  </div></div>
 </div></div>
</main>
</body>
</html>
