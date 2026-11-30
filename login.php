<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

$mensagemErro = '';
if (isset($_GET['erro'])) {
    $mensagens = [
        'login'   => 'Login inválido.',
        'campos'  => 'Informe o login e a senha.',
        'sistema' => 'Não foi possível validar o login. Tente novamente.',
    ];
    $mensagemErro = $mensagens[$_GET['erro']] ?? '';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - RoomConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Carrega cabeçalho e rodapé após o carregamento do DOM.
        document.addEventListener('DOMContentLoaded', function () {
            fetch('cabecalho.html')
                .then(function (resp) {
                    if (!resp.ok) { throw new Error('Erro ao carregar o cabeçalho.'); }
                    return resp.text();
                })
                .then(function (html) { document.getElementById('menu').innerHTML = html; })
                .catch(function (erro) { console.error(erro); });

            fetch('rodape.html')
                .then(function (resp) {
                    if (!resp.ok) { throw new Error('Erro ao carregar o rodapé.'); }
                    return resp.text();
                })
                .then(function (html) { document.getElementById('rodape').innerHTML = html; })
                .catch(function (erro) { console.error(erro); });
        });

        // Mostra ou oculta a senha.
        function mostrarSenha() {
            const c = document.getElementById('senha');
            c.type = (c.type === 'password') ? 'text' : 'password';
        }
    </script>
</head>
<body class="bg-light min-vh-100 d-flex flex-column">
    <div id="menu"></div>

    <main class="container flex-fill d-flex align-items-center justify-content-center py-4">
        <div class="row justify-content-center w-100">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="bg-white shadow rounded px-4 px-md-5 pt-3 pb-3">
                    <div class="text-center mb-4">
                        <i class="bi bi-layers-fill fs-1 text-primary"></i>
                        <h1 class="text-primary h3 mb-2">RoomConnect</h1>
                        <p class="text-secondary mb-0">Informe seus dados para entrar.</p>
                    </div>

                    <?php if ($mensagemErro !== ''): ?>
                        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($mensagemErro, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <form action="login_validar.php" method="post">
                        <div class="mb-3">
                            <label for="usuario" class="form-label">Usuário (e-mail)</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" placeholder="Digite seu usuário" autocomplete="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha" name="senha" placeholder="Digite sua senha" autocomplete="current-password" required>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="ver" onclick="mostrarSenha()">
                                <label class="form-check-label" for="ver">Mostrar senha</label>
                            </div>
                        </div>
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-box-arrow-in-right me-2"></i>Entrar</button>
                        </div>
                    </form>
                    <p class="text-center text-secondary small mb-0">Ainda não possui conta? <a href="cadastro.php">Cadastre-se</a></p>
                </div>
            </div>
        </div>
    </main>

    <div id="rodape"></div>
</body>
</html>
