<?php
$titulo = 'Salas';
require __DIR__ . '/inc/topo.php';
$pdo = Conexao::conectar();
$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['acao'] ?? '') === 'salvar') {
            $nome = trim((string)($_POST['nome'] ?? ''));
            $cap  = (int)($_POST['capacidade'] ?? 0);
            $loc  = trim((string)($_POST['localizacao'] ?? ''));
            if ($nome === '' || $cap < 1) {
                $erro = 'Informe o nome e uma capacidade válida.';
            } else {
                $pdo->prepare('INSERT INTO tb_salas (nome, capacidade, localizacao) VALUES (:n,:c,:l)')
                    ->execute([':n' => $nome, ':c' => $cap, ':l' => $loc]);
                header('Location: salas.php'); exit;
            }
        } elseif (($_POST['acao'] ?? '') === 'alternar') {
            $pdo->prepare('UPDATE tb_salas SET ativa = NOT ativa WHERE sala_id = :id')
                ->execute([':id' => (int)$_POST['id']]);
            header('Location: salas.php'); exit;
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $erro = 'Erro ao processar a solicitação.';
    }
}
$salas = $pdo->query('SELECT * FROM tb_salas ORDER BY nome')->fetchAll();
?>
<?php if ($erro): ?><div class="alert alert-danger"><?= h($erro) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body">
    <h3 class="h5 mb-3">Cadastrar sala</h3>
    <form method="post">
      <input type="hidden" name="acao" value="salvar">
      <div class="mb-3"><label class="form-label">Nome</label><input name="nome" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Capacidade</label><input type="number" min="1" name="capacidade" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Localização</label><input name="localizacao" class="form-control"></div>
      <button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Salvar</button>
    </form>
  </div></div></div>
  <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body">
    <h3 class="h5 mb-3">Salas cadastradas</h3>
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Nome</th><th>Capacidade</th><th>Local</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($salas as $s): ?>
        <tr>
          <td><?= h($s['nome']) ?></td><td><?= (int)$s['capacidade'] ?></td><td><?= h($s['localizacao']) ?></td>
          <td><span class="badge text-bg-<?= $s['ativa'] ? 'success' : 'secondary' ?>"><?= $s['ativa'] ? 'Ativa' : 'Inativa' ?></span></td>
          <td class="text-end"><form method="post" class="d-inline">
            <input type="hidden" name="acao" value="alternar"><input type="hidden" name="id" value="<?= (int)$s['sala_id'] ?>">
            <button class="btn btn-sm btn-outline-secondary"><?= $s['ativa'] ? 'Desativar' : 'Ativar' ?></button></form></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table></div>
  </div></div></div>
</div>
<?php require __DIR__ . '/inc/fim.php'; ?>
