<?php
$titulo = 'Agendamentos';
require __DIR__ . '/inc/topo.php';
$pdo = Conexao::conectar();
$uid = $_SESSION['usuario_id'];
$erro = ''; $ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['acao'] ?? '') === 'cancelar') {
            // Só o dono da reserva pode cancelar.
            $pdo->prepare("UPDATE tb_agendamentos SET status='cancelado' WHERE agendamento_id=:id AND usuario_id=:u")
                ->execute([':id' => (int)$_POST['id'], ':u' => $uid]);
            header('Location: agendamentos.php?ok=cancelado'); exit;
        }

        $sala = (int)($_POST['sala_id'] ?? 0);
        $data = (string)($_POST['data'] ?? '');
        $ini  = (string)($_POST['hora_inicio'] ?? '');
        $fim  = (string)($_POST['hora_fim'] ?? '');
        $fin  = trim((string)($_POST['finalidade'] ?? ''));

        if (!$sala || $data === '' || $ini === '' || $fim === '' || $fin === '') {
            $erro = 'Preencha todos os campos.';
        } elseif ($data < date('Y-m-d')) {
            $erro = 'Não é possível agendar em data passada.';
        } elseif ($ini >= $fim) {
            $erro = 'O horário final deve ser maior que o inicial.';
        } else {
            // Verifica conflito de horário na mesma sala.
            $st = $pdo->prepare("SELECT COUNT(*) FROM tb_agendamentos
                WHERE sala_id=:s AND data=:d AND status='ativo'
                AND hora_inicio < :fim AND hora_fim > :ini");
            $st->execute([':s' => $sala, ':d' => $data, ':ini' => $ini, ':fim' => $fim]);
            if ($st->fetchColumn() > 0) {
                $erro = 'Já existe um agendamento nesta sala que conflita com o horário escolhido.';
            } else {
                $pdo->prepare('INSERT INTO tb_agendamentos (sala_id, usuario_id, data, hora_inicio, hora_fim, finalidade)
                               VALUES (:s,:u,:d,:i,:f,:fin)')
                    ->execute([':s'=>$sala, ':u'=>$uid, ':d'=>$data, ':i'=>$ini, ':f'=>$fim, ':fin'=>$fin]);
                header('Location: agendamentos.php?ok=criado'); exit;
            }
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $erro = 'Erro ao processar o agendamento.';
    }
}
if (isset($_GET['ok'])) { $ok = $_GET['ok'] === 'criado' ? 'Agendamento realizado!' : 'Agendamento cancelado.'; }

$salas = $pdo->query('SELECT sala_id, nome, capacidade FROM tb_salas WHERE ativa IS TRUE ORDER BY nome')->fetchAll();
$lista = $pdo->query("SELECT a.*, s.nome AS sala, u.nome AS usuario
    FROM tb_agendamentos a
    JOIN tb_salas s ON s.sala_id=a.sala_id JOIN tb_usuarios u ON u.usuario_id=a.usuario_id
    WHERE a.status='ativo' AND a.data >= CURDATE()
    ORDER BY a.data, a.hora_inicio")->fetchAll();
?>
<?php if ($erro): ?><div class="alert alert-danger"><?= h($erro) ?></div><?php endif; ?>
<?php if ($ok): ?><div class="alert alert-success"><?= h($ok) ?></div><?php endif; ?>
<div class="row g-4">
  <div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body">
    <h3 class="h5 mb-3">Novo agendamento</h3>
    <form method="post">
      <div class="mb-3"><label class="form-label">Sala</label>
        <select name="sala_id" class="form-select" required>
          <option value="">Selecione...</option>
          <?php foreach ($salas as $s): ?>
            <option value="<?= (int)$s['sala_id'] ?>"><?= h($s['nome']) ?> (<?= (int)$s['capacidade'] ?> lugares)</option>
          <?php endforeach; ?>
        </select></div>
      <div class="mb-3"><label class="form-label">Data</label><input type="date" name="data" min="<?= date('Y-m-d') ?>" class="form-control" required></div>
      <div class="row">
        <div class="col-6 mb-3"><label class="form-label">Início</label><input type="time" name="hora_inicio" class="form-control" required></div>
        <div class="col-6 mb-3"><label class="form-label">Fim</label><input type="time" name="hora_fim" class="form-control" required></div>
      </div>
      <div class="mb-3"><label class="form-label">Finalidade</label><input name="finalidade" maxlength="200" class="form-control" required></div>
      <button class="btn btn-primary w-100"><i class="bi bi-calendar-plus me-1"></i>Agendar</button>
    </form>
  </div></div></div>
  <div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body">
    <h3 class="h5 mb-3">Próximos agendamentos</h3>
    <div class="table-responsive"><table class="table align-middle">
      <thead><tr><th>Data</th><th>Horário</th><th>Sala</th><th>Responsável</th><th>Finalidade</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($lista as $a): ?>
        <tr>
          <td><?= date('d/m/Y', strtotime($a['data'])) ?></td>
          <td><?= substr($a['hora_inicio'],0,5) ?>–<?= substr($a['hora_fim'],0,5) ?></td>
          <td><?= h($a['sala']) ?></td><td><?= h($a['usuario']) ?></td><td><?= h($a['finalidade']) ?></td>
          <td class="text-end">
            <?php if ((int)$a['usuario_id'] === $uid): ?>
            <form method="post" onsubmit="return confirm('Cancelar este agendamento?')">
              <input type="hidden" name="acao" value="cancelar"><input type="hidden" name="id" value="<?= (int)$a['agendamento_id'] ?>">
              <button class="btn btn-sm btn-outline-danger">Cancelar</button></form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; if (!$lista): ?>
        <tr><td colspan="6" class="text-center text-secondary">Nenhum agendamento futuro.</td></tr>
      <?php endif; ?>
      </tbody></table></div>
  </div></div></div>
</div>
<?php require __DIR__ . '/inc/fim.php'; ?>
