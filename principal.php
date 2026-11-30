<?php
$titulo = 'Página Inicial';
require __DIR__ . '/inc/topo.php';
$pdo = Conexao::conectar();
$uid = $_SESSION['usuario_id'];
$totSalas = (int)$pdo->query("SELECT COUNT(*) FROM tb_salas WHERE ativa IS TRUE")->fetchColumn();
$st = $pdo->prepare("SELECT COUNT(*) FROM tb_agendamentos WHERE usuario_id = :u AND status='ativo' AND data >= CURDATE()");
$st->execute([':u' => $uid]);
$meus = (int)$st->fetchColumn();
$hoje = (int)$pdo->query("SELECT COUNT(*) FROM tb_agendamentos WHERE status='ativo' AND data = CURDATE()")->fetchColumn();
?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body p-4">
  <h2 class="h4">Bem-vindo(a), <?= h($_SESSION['nome']) ?>!</h2>
  <p class="text-secondary mb-0">Acompanhe as principais informações do sistema.</p>
</div></div>
<div class="row g-3">
  <?php foreach ([['Salas ativas',$totSalas,'bi-door-open'],['Meus agendamentos futuros',$meus,'bi-calendar-check'],['Reservas hoje',$hoje,'bi-clock']] as [$t,$n,$i]): ?>
  <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body d-flex align-items-center">
    <i class="bi <?= $i ?> fs-1 text-primary me-3"></i>
    <div><div class="fs-3 fw-bold"><?= $n ?></div><div class="text-secondary"><?= $t ?></div></div>
  </div></div></div>
  <?php endforeach; ?>
</div>
<a href="agendamentos.php" class="btn btn-primary mt-4"><i class="bi bi-plus-lg me-1"></i>Novo agendamento</a>
<?php require __DIR__ . '/inc/fim.php'; ?>
