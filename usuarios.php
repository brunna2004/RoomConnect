<?php
$titulo = 'Usuários';
require __DIR__ . '/inc/topo.php';
$usuarios = Conexao::conectar()->query('SELECT nome, email, cpf, criado_em, ativo FROM tb_usuarios ORDER BY nome')->fetchAll();
?>
<div class="card border-0 shadow-sm"><div class="card-body">
  <div class="table-responsive"><table class="table align-middle">
    <thead><tr><th>Nome</th><th>E-mail</th><th>CPF</th><th>Cadastro</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($usuarios as $u): ?>
      <tr><td><?= h($u['nome']) ?></td><td><?= h($u['email']) ?></td><td><?= h($u['cpf']) ?></td>
        <td><?= date('d/m/Y', strtotime($u['criado_em'])) ?></td>
        <td><span class="badge text-bg-<?= $u['ativo'] ? 'success' : 'secondary' ?>"><?= $u['ativo'] ? 'Ativo' : 'Inativo' ?></span></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</div></div>
<?php require __DIR__ . '/inc/fim.php'; ?>
