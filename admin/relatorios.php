<?php
include 'conexao.php';

// Totais gerais
$totalPedidos = $conn->query("SELECT COUNT(*) AS total FROM pedidos")->fetch_assoc()['total'];
$totalEntregues = $conn->query("SELECT COUNT(*) AS total FROM pedidos WHERE status = 'entregue'")->fetch_assoc()['total'];
$totalPendentes = $totalPedidos - $totalEntregues;
$totalVendas = $conn->query("SELECT SUM(total) AS soma FROM pedidos WHERE status = 'entregue'")->fetch_assoc()['soma'] ?? 0;
$ticketMedio = $totalEntregues > 0 ? $totalVendas / $totalEntregues : 0;

// Verificação de existência das colunas
$temFormaPagamento = $conn->query("SHOW COLUMNS FROM pedidos LIKE 'forma_pagamento'")->num_rows > 0;

// Análise de produtos via campo 'produtos'
$contagemProdutos = [];
$pedidosProdutos = $conn->query("SELECT produtos FROM pedidos WHERE status = 'entregue'");

while ($row = $pedidosProdutos->fetch_assoc()) {
  $itens = explode(",", $row['produtos']);
  foreach ($itens as $item) {
    // Remove padrões como "x1", "x 1", "1x", "1 x"
    $item = strtolower(trim($item));
    $item = preg_replace('/(x\s*\d+|\d+\s*x)/i', '', $item); // Remove "x1", "1x"
    $item = preg_replace('/\br\b/i', '', $item); // Remove letra R isolada
    $item = preg_replace('/[^a-zà-ú\s]/i', '', $item); // Remove tudo que não for letra ou espaço
    $item = preg_replace('/\s+/', ' ', $item); // Remove espaços duplos
    $item = ucwords(trim($item));
    


    if ($item !== '') {
      $contagemProdutos[$item] = ($contagemProdutos[$item] ?? 0) + 1;
    }
  }
}

arsort($contagemProdutos);
$maisVendidos = array_slice($contagemProdutos, 0, 5, true);
$menosVendidos = array_slice($contagemProdutos, -5, 5, true);

// Formas de pagamento
if ($temFormaPagamento) {
  $formasPagamento = $conn->query("SELECT pagamento, COUNT(*) as qtd FROM pedidos GROUP BY pagamento");
}

// Cliente mais recorrente
$clienteRecorrente = $conn->query("SELECT nome_cliente, COUNT(*) as qtd FROM pedidos GROUP BY nome_cliente ORDER BY qtd DESC LIMIT 1")->fetch_assoc();

// Pedido mais caro
$pedidoMaisCaro = $conn->query("SELECT MAX(total) as maximo FROM pedidos WHERE status = 'entregue'")->fetch_assoc()['maximo'] ?? 0;

// Pedidos por dia da semana
$dias = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$dadosDiaSemana = array_fill(0, 7, 0);
$resDias = $conn->query("SELECT DAYOFWEEK(data_pedido) as dia, COUNT(*) as qtd FROM pedidos GROUP BY dia");
while ($r = $resDias->fetch_assoc()) {
  $dadosDiaSemana[$r['dia'] - 1] = (int)$r['qtd'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Relatórios | Fome Burguer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background: #fff3f3; font-family: 'Segoe UI', sans-serif; }
    .card { border-radius: 12px; margin-bottom: 20px; border: none; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    .table thead th { background-color: #ffe5e5; }
    .table td, .table th { vertical-align: middle; }
    canvas { max-height: 160px !important; }
    .section-title { margin-top: 40px; font-weight: 600; color: #c00; border-bottom: 2px solid #c00; padding-bottom: 5px; margin-bottom: 15px; }
    .lista-relatorio {
  list-style: none;
  padding-left: 0;
  margin: 0 0 20px 0;
}

.lista-relatorio li {
  background: #fff;
  border-left: 5px solid #e4002b;
  padding: 12px 16px;
  margin-bottom: 10px;
  border-radius: 10px;
  color: #333;
  font-weight: 500;
  box-shadow: 0 2px 6px rgba(0,0,0,0.05);
  transition: 0.3s;
}

.lista-relatorio li:hover {
  background: #fff5f5;
  transform: translateX(3px);
}

    .card h6 { color: #444; }
  </style>
</head>
<body>
<div class="container py-4">
<a href="index.php" class="btn btn-outline-danger ms-4 mt-3 mb-2">← Voltar para o Painel</a>
<h2 class="text-danger mb-4 text-center">📊 Relatórios de Desempenho</h2>

  <div class="row mb-4 text-center">
    <div class="col-md-3">
      <div class="card bg-light shadow-sm"><div class="card-body"><h6>Total de Pedidos</h6><h4><?= $totalPedidos ?></h4></div></div>
    </div>
    <div class="col-md-3">
      <div class="card bg-success text-white shadow-sm"><div class="card-body"><h6>Pedidos Entregues</h6><h4><?= $totalEntregues ?></h4></div></div>
    </div>
    <div class="col-md-3">
      <div class="card bg-warning text-dark shadow-sm"><div class="card-body"><h6>Pedidos Pendentes</h6><h4><?= $totalPendentes ?></h4></div></div>
    </div>
    <div class="col-md-3">
      <div class="card bg-primary text-white shadow-sm"><div class="card-body"><h6>Ticket Médio</h6><h4>R$ <?= number_format($ticketMedio, 2, ',', '.') ?></h4></div></div>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm"><div class="card-body"><canvas id="graficoPedidos"></canvas></div></div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm"><div class="card-body"><canvas id="graficoSemana"></canvas></div></div>
    </div>
  </div>

  <h5 class="section-title">📦 Produtos Mais Vendidos</h5>
<ul class="lista-relatorio">
  <?php foreach ($maisVendidos as $produto => $qtd): ?>
    <li><strong><?= htmlspecialchars($produto) ?></strong>: <?= $qtd ?> vendas</li>
  <?php endforeach; ?>
</ul>


  <h5 class="section-title">📉 Produtos com Menor Saída</h5>
  <ul class="lista-relatorio">
    <?php foreach ($menosVendidos as $produto => $qtd): ?>
      <li><strong><?= htmlspecialchars($produto) ?></strong>: <?= $qtd ?> vendas</li>
    <?php endforeach; ?>
  </ul>

  <?php if ($temFormaPagamento): ?>
  <h5 class="section-title">💳 Formas de Pagamento Utilizadas</h5>
  <ul class="lista-relatorio">
    <?php while ($fp = $formasPagamento->fetch_assoc()): ?>
      <li><strong><?= ucfirst($fp['pagamento']) ?></strong>: <?= $fp['qtd'] ?> vezes</li>
    <?php endwhile; ?>
  </ul>
  <?php endif; ?>

  <h5 class="section-title">👥 Cliente Mais Recorrente</h5>
<ul class="lista-relatorio">
  <li><strong><?= htmlspecialchars($clienteRecorrente['nome_cliente']) ?></strong>: <?= $clienteRecorrente['qtd'] ?> pedidos</li>
</ul>

<h5 class="section-title">💰 Pedido Mais Caro</h5>
<ul class="lista-relatorio">
  <li><strong>R$ <?= number_format($pedidoMaisCaro, 2, ',', '.') ?></strong></li>
</ul>


  
</div>

<script>
const ctx = document.getElementById('graficoPedidos').getContext('2d');
new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Entregues', 'Pendentes'],
    datasets: [{
      data: [<?= $totalEntregues ?>, <?= $totalPendentes ?>],
      backgroundColor: ['#28a745', '#ffc107']
    }]
  },
  options: {
    plugins: {
      legend: { position: 'bottom' },
      title: { display: true, text: 'Status dos Pedidos' }
    }
  }
});

const ctx2 = document.getElementById('graficoSemana').getContext('2d');
new Chart(ctx2, {
  type: 'bar',
  data: {
    labels: <?= json_encode($dias) ?>,
    datasets: [{
      label: 'Pedidos por Dia da Semana',
      data: <?= json_encode($dadosDiaSemana) ?>,
      backgroundColor: '#e4002b'
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { display: false },
      title: { display: true, text: 'Distribuição Semanal' }
    },
    scales: { y: { beginAtZero: true } }
  }
});
</script>
</body>
</html>
