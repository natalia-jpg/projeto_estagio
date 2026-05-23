<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("conexao.php"); 

$clientes = [];
$sql = "SELECT id, nome_noiva ,nome_noivo FROM cliente WHERE status=1";
if($res = $conn->query($sql)){
    while($r = $res->fetch_object()){
        $clientes[] = $r;
    }
} else {
    echo "<div class='alert alert-danger'>Erro ao buscar clientes: " . $conn->error . "</div>";
}

$produtos = [];
$sql2 = "SELECT id, nome FROM produto WHERE 1";
if($res2 = $conn->query($sql2)){
    while($r2 = $res2->fetch_object()){
        $produtos[] = $r2;
    }
} else {
    echo "<div class='alert alert-danger'>Erro ao buscar produtos: " . $conn->error . "</div>";
}
?>

<div class="card">
  <div class="card-body">
    <h4 class="card-title">Criar Lista de Casamento</h4>

    <form action="index.php?page=salvar_lista" method="POST">
      <div class="mb-3">
        <label for="cliente_id" class="form-label">Selecione o Cliente</label>
        <select id="cliente_id" name="cliente_id" class="form-select" required>
          <option value="">Selecionar</option>
          <?php foreach($clientes as $c): ?>
            <option value="<?= htmlspecialchars($c->id) ?>"><?= htmlspecialchars($c->nome_noiva) ?> <?= htmlspecialchars($c->nome_noivo) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Selecione os Produtos</label>
        <div class="row">
          <?php if(count($produtos) === 0): ?>
            <div class="col-12"><div class="alert alert-warning">Nenhum produto encontrado.</div></div>
          <?php else: ?>
            <?php foreach($produtos as $p): ?>
              <div class="col-6 col-md-4">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="produtos[]" value="<?= htmlspecialchars($p->id) ?>" id="prod_<?= htmlspecialchars($p->id) ?>">
                  <label class="form-check-label" for="prod_<?= htmlspecialchars($p->id) ?>">
                    <?= htmlspecialchars($p->nome) ?>
                  </label>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <button style="background:#D9C4A3; color:#4E3B2F; border:none; padding:10px 16px; border-radius:6px;">
        Criar
      </button>
      <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
</div>
