<?php
include 'conexao.php';

// Atualiza status do pedido
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && isset($_POST['acao'])) {
  $id = intval($_POST['id']);
  $acao = $_POST['acao'];

  if ($acao === 'confirmar') {
    $conn->query("UPDATE pedidos SET status = 'aceito' WHERE id = $id");
  } elseif ($acao === 'despachar') {
    $conn->query("UPDATE pedidos SET status = 'despachado' WHERE id = $id");
  } elseif ($acao === 'entregar') {
    $conn->query("UPDATE pedidos SET status = 'entregue' WHERE id = $id");
  } elseif ($acao === 'cancelar') {
    $conn->query("UPDATE pedidos SET status = 'cancelado' WHERE id = $id");
  }
  exit;
}

// Busca pedidos incluindo bairro do cliente
$where = "";
if (!empty($_GET['status'])) {
  $status = $conn->real_escape_string($_GET['status']);
  $where = "WHERE p.status = '$status'";
}

// Nova consulta com JOIN para obter o bairro
$pedidos = $conn->query("
  SELECT 
    p.*, 
    c.bairro AS bairro_cliente
  FROM pedidos p
  LEFT JOIN clientes c ON p.cliente_id = c.id
  $where
  ORDER BY p.data_pedido DESC
");

while ($p = $pedidos->fetch_assoc()):
  ?>
  <div class="pedido-card" id="pedido-<?= $p['id'] ?>" data-id="<?= $p['id'] ?>" data-novo="true">
    <div class="d-flex justify-content-between align-items-center">
      <div class="pedido-titulo">
        <span class="numero-pedido">#<?= $p['id'] ?></span> -
        <span class="nome-cliente"><?= htmlspecialchars($p['nome_cliente']) ?></span>
      </div>
      <div class="text-muted small"><?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></div>
    </div>

    <hr>

    <div class="pedido-itens mb-2">
      <strong>🧾 Produtos:</strong><br>
      <div class="itens">
        <?php
        $linhas = explode("\n", $p['produtos']);
        foreach ($linhas as $linha):
          $linha = trim($linha);
          if ($linha === '')
            continue;
          // Verifica se há observação (ex: "2x Fome Burger - Sem cebola")
          if (strpos($linha, ' - ') !== false) {
            [$principal, $obs] = explode(' - ', $linha, 2);
          } else {
            $principal = $linha;
            $obs = '';
          }
          ?>
          <div class="item-pedido">
            <div class="quantidade-nome"><?= htmlspecialchars($principal) ?></div>
            <?php if ($obs): ?>
              <div class="observacao"><?= htmlspecialchars($obs) ?></div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="pedido-nome mb-2">
      <strong>📍 Endereço:</strong>
      <span class="endereco"><?= htmlspecialchars($p['endereco']) ?></span><br>
      <?php if (!empty($p['bairro_cliente'])): ?>
        <strong>🏙️ Bairro:</strong> <?= htmlspecialchars($p['bairro_cliente']) ?>
      <?php endif; ?>
    </div>

    <div class="row g-2 mb-2">
      <div class="col-6">
        <div class="bg-light p-2 rounded">
          <strong>💳 Pagamento:</strong><br>
          <span class="forma-pagamento"><?= htmlspecialchars($p['pagamento']) ?></span>
        </div>
      </div>
      <div class="col-6">
        <div class="bg-light p-2 rounded">
          <strong>💰 Total:</strong><br>
          <span class="valor-total">R$ <?= number_format($p['total'], 2, ',', '.') ?></span>
        </div>
      </div>
    </div>

    <div class="d-flex flex-column flex-md-row gap-2 mt-3">
      <?php if (strtolower($p['status']) === 'pendente'): ?>
        <button class="btn btn-success w-100" onclick="atualizarStatus(<?= $p['id'] ?>, 'confirmar')">✅ Confirmar
          Pedido</button>
      <?php elseif (strtolower($p['status']) === 'aceito'): ?>
        <button class="btn btn-primary w-100" onclick="atualizarStatus(<?= $p['id'] ?>, 'despachar')">📦 Despachar
          Pedido</button>
      <?php endif; ?>

      <?php if (in_array(strtolower($p['status']), ['pendente', 'aceito'])): ?>
        <button class="btn btn-danger w-100" onclick="atualizarStatus(<?= $p['id'] ?>, 'cancelar')">❌ Cancelar
          Pedido</button>
      <?php endif; ?>

      <button class="btn btn-secondary w-100" onclick="imprimirPedido(<?= $p['id'] ?>)">🖨️ Imprimir</button>
    </div>
  </div>

<?php endwhile; ?>