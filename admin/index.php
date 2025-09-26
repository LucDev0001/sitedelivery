<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
  header("Location: login.php");
  exit;
}

include 'conexao.php';

// Carrega produtos da categoria Promoção
$promocoes = $conn->query("
  SELECT p.id, p.nome 
  FROM produtos p
  INNER JOIN categorias c ON p.categoria_id = c.id
  WHERE c.nome = 'Promoção'
  ORDER BY p.nome ASC
");


// Controle de loja aberta/fechada
if (isset($_POST['toggle_loja'])) {
  $novoStatus = $_POST['status_loja'] === '1' ? '0' : '1';
  $conn->query("UPDATE configuracoes SET valor = '$novoStatus' WHERE chave = 'loja_aberta'");
}


// Verifica status atual da loja
$statusLoja = $conn->query("SELECT valor FROM configuracoes WHERE chave = 'loja_aberta'")->fetch_assoc()['valor'] ?? '1';

// Total de pedidos
$result1 = $conn->query("SELECT COUNT(*) AS total FROM pedidos");
$totalPedidos = $result1 ? $result1->fetch_assoc()['total'] : 0;

// Pedidos entregues
$result2 = $conn->query("SELECT COUNT(*) AS total FROM pedidos WHERE status = 'entregue'");
$entregues = $result2 ? $result2->fetch_assoc()['total'] : 0;

$pendentes = $totalPedidos - $entregues;

$result3 = $conn->query("SELECT COUNT(*) AS total FROM produtos");
$totalProdutos = $result3 ? $result3->fetch_assoc()['total'] : 0;

$result4 = $conn->query("SELECT SUM(total) AS total FROM pedidos WHERE status = 'entregue'");
$total = $result4 ? floatval($result4->fetch_assoc()['total']) : 0.00;

$ticketMedio = $entregues > 0 ? $total / $entregues : 0;

$dataPedidos = [];
$dataVendas = [];
$labelsDias = [];

for ($i = 6; $i >= 0; $i--) {
  $dia = date('Y-m-d', strtotime("-$i days"));
  $labelsDias[] = date('d/m', strtotime($dia));
  $queryPedidos = $conn->query("SELECT COUNT(*) AS qtd, SUM(total) AS total FROM pedidos WHERE DATE(data_pedido) = '$dia'");
  $res = $queryPedidos->fetch_assoc();
  $dataPedidos[] = $res['qtd'] ?? 0;
  $dataVendas[] = $res['total'] ?? 0;
}

$sql = "
  SELECT nome_cliente, COUNT(*) AS pedidos, SUM(total) AS total_gasto,
         ROUND(SUM(total) / COUNT(*), 2) AS ticket_medio
  FROM pedidos
  GROUP BY nome_cliente
  ORDER BY total_gasto DESC
  LIMIT 5
";
$rankingClientes = $conn->query($sql);

$filtro = "";
if (!empty($_GET['ano']))
  $filtro .= " AND YEAR(data_pedido) = " . intval($_GET['ano']);
if (!empty($_GET['mes']))
  $filtro .= " AND MONTH(data_pedido) = " . intval($_GET['mes']);
?>


<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">

  <!-- Web App: Manifesto -->
  <link rel="manifest" href="/manifest.json">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="Fome Burguer Admin">
  <link rel="apple-touch-icon" href="/imagens/LogoLoja.jpg">
  <meta name="theme-color" content="#e53935">
  <title>Dashboard | Fome Burguer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap');

    :root {
      --vermelho: #e53935;
      --vermelho-hover: #c62828;
      --fundo-claro: #fff3f3;
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      overflow-x: hidden;
      font-family: 'Roboto', sans-serif;
      background: var(--fundo-claro);
      transition: background 0.3s, color 0.3s;
    }

    .dark-mode {
      background: #1e1e1e !important;
      color: #eee !important;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 220px;
      height: 100%;
      background: var(--vermelho);
      padding: 20px 10px;
      color: white;
      z-index: 1030;
      transition: transform 0.3s ease-in-out;
    }

    .sidebar-toggle {
      background: var(--vermelho);
      color: white;
      border: none;
      padding: 12px 16px;
      border-radius: 0;
      width: 100%;
      font-size: 18px;
      font-weight: 500;
      z-index: 1050;
      position: fixed;
      top: 0;
      left: 0;
      display: none;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }




    @media (max-width: 767px) {
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s ease;
      }



      .sidebar-toggle {
        display: block;
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .container {
        padding-top: 60px;
        /* espaço para o botão fixo */
      }
    }




    .modo-btn {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1040;
    }

    #btnTopo {
      display: none;
      position: fixed;
      bottom: 20px;
      right: 20px;
      z-index: 1050;
      font-size: 20px;
      background-color: var(--vermelho);
      color: white;
      border: none;
      border-radius: 50%;
      width: 45px;
      height: 45px;
      text-align: center;
      line-height: 45px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
      transition: all 0.3s ease-in-out;
    }

    #btnTopo:hover {
      background-color: var(--vermelho-hover);
    }

    .container {
      width: 100%;
      max-width: 1200px;
      margin-left: 240px;
      padding: 20px;
      transition: margin-left 0.3s ease-in-out;
    }

    .metricas-section,
    .charts-section {
      display: grid;
      gap: 20px;
      margin: 0 auto 30px auto;
      background: white;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      width: 100%;
      max-width: 1000px;
    }

    .metricas-section {
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    }

    .charts-section {
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    }

    .card-indicador {
      border-radius: 20px;
      padding: 20px;
      color: #fff;
      min-height: 120px;
    }

    .card-vendas {
      background: var(--vermelho);
    }

    .card-meta {
      background: #ec407a;
    }

    .card-ticket {
      background: #43a047;
    }

    .chart-card {
      background: #fff;
      border-radius: 16px;
      padding: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      width: 100%;
    }

    .rank-section {
      width: 100%;
      max-width: 1000px;
      margin: 0 auto 30px auto;
      background: #fff;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
      overflow-x: auto;
    }

    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 10px;
      margin-bottom: 20px;
    }

    table {
      min-width: 600px;
    }

    @media(max-width: 767px) {
      .sidebar {
        transform: translateX(-100%);
      }

      .sidebar.show {
        transform: translateX(0);
      }

      .sidebar-toggle {
        display: block;
      }

      .container {
        margin-left: 0;
        width: 100%;
        padding: 16px;
        padding-top: 60px;
        /* espaço para o botão fixo */
      }

      .metricas-section,
      .charts-section {
        grid-template-columns: 1fr;
        padding: 16px;
      }

      .chart-card,
      .rank-section {
        padding: 16px;
      }

      .filter-bar select,
      .filter-bar button {
        width: 100%;
      }

      h2,
      h5,
      .card-indicador h4 {
        text-align: center;
      }

      .modo-btn {
        top: 70px;
        right: 10px;
      }

      .rank-section {
        padding: 12px;
        border-radius: 12px;
        overflow-x: auto;
        width: 100%;
        font-size: 14px;
      }

      .rank-section table {
        font-size: 13px;
        min-width: 100%;
      }

      .rank-section h5 {
        text-align: center;
        font-size: 18px;
        margin-bottom: 12px;
      }

      .rank-section table th,
      .rank-section table td {
        white-space: nowrap;
        padding: 6px 10px;
      }
    }
  </style>

</head>

<body>
  <button class="btn btn-sm btn-dark modo-btn" onclick="document.body.classList.toggle('dark-mode')">
    <i class="bi bi-moon-stars-fill"></i>
  </button>

  <button id="menuToggle" class="sidebar-toggle" onclick="toggleSidebar()">☰ Menu</button>


  <aside id="sidebar" class="sidebar">
    <h4 class="text-white">🍔 Fome Burguer</h4>
    <ul class="nav flex-column mt-4">
      <li class="nav-item mb-2"><a class="nav-link text-white" href="gerenciar_cardapio.php"><i
            class="bi bi-box-seam me-2"></i>Cardápio</a></li>
      <li class="nav-item mb-2"><a class="nav-link text-white" href="pedidos.php"><i
            class="bi bi-receipt me-2"></i>Pedidos</a></li>
      <li class="nav-item mb-2"><a class="nav-link text-white" href="relatorios.php"><i
            class="bi bi-graph-up me-2"></i>Relatórios</a></li>
      <li class="nav-item mb-2"> <a class="nav-link text-white" href="https://fomeburguer.com/"
          target="_blank"><i class="bi bi-box-arrow-right me-2"></i>Visitar Loja</a></li>
      <form action="resetar_pedidos.php" method="POST"
        onsubmit="return confirm('Tem certeza que deseja apagar todos os pedidos?')">
        <button class="btn btn-warning">🗑️ Resetar Pedidos</button>
      </form>
      <li class="nav-item mb-2"><a class="nav-link text-white" href="gerenciar_anuncios.php"><i
            class="bi bi-megaphone-fill me-2"></i>Gerenciar Anuncios</a></li>


      <li class="nav-item mb-2"> <a class="nav-link text-white" href="logout.php"><i
            class="bi bi-box-arrow-right me-2"></i>Sair</a></li>

    </ul>
  </aside>
  <button onclick="voltarAoTopo()" id="btnTopo" title="Voltar ao topo">↑</button>
  </div>
  <div class="container">
    <h2 class="text-danger">📊 Painel Fome Burguer</h2>

    <form method="GET" class="filter-bar">
      <select name="ano" class="form-select w-auto">
        <option value="">Ano</option>
        <option value="2023" <?= isset($_GET['ano']) && $_GET['ano'] == '2023' ? 'selected' : '' ?>>2023</option>
        <option value="2024" <?= isset($_GET['ano']) && $_GET['ano'] == '2024' ? 'selected' : '' ?>>2024</option>
      </select>
      <select name="mes" class="form-select w-auto">
        <option value="">Mês</option>
        <option value="01" <?= isset($_GET['mes']) && $_GET['mes'] == '01' ? 'selected' : '' ?>>Janeiro</option>
        <option value="02" <?= isset($_GET['mes']) && $_GET['mes'] == '02' ? 'selected' : '' ?>>Fevereiro</option>
        <option value="03" <?= isset($_GET['mes']) && $_GET['mes'] == '03' ? 'selected' : '' ?>>Março</option>
        <option value="04" <?= isset($_GET['mes']) && $_GET['mes'] == '04' ? 'selected' : '' ?>>Abril</option>
      </select>
      <button class="btn btn-danger">Filtrar</button>
    </form>

    <?php
    $lojaAberta = $conn->query("SELECT valor FROM configuracoes WHERE chave = 'loja_aberta'")->fetch_assoc()['valor'];
    ?>
    <form method="POST" action="toggle_loja.php" class="mb-4">
      <button class="btn <?= $lojaAberta == '1' ? 'btn-danger' : 'btn-success' ?>">
        <?= $lojaAberta == '1' ? '🔒 Fechar Loja' : '✅ Abrir Loja' ?>
      </button>
    </form>


    <div class="metricas-section">
      <div class="card-indicador card-vendas">
        <h4>Faturamento</h4>
        <p>R$ <?= number_format($total, 2, ',', '.') ?></p>
      </div>

      <div class="card-indicador card-ticket">
        <h4>Ticket Médio</h4>
        <p>R$ <?= number_format($ticketMedio, 2, ',', '.') ?></p>
      </div>
    </div>

    <div class="charts-section">
      <div class="chart-card">
        <h5>Status dos Pedidos</h5>
        <canvas id="graficoPedidos"></canvas>
      </div>
      <div class="chart-card">
        <h5>Pedidos - Últimos 7 dias</h5>
        <canvas id="graficoPedidosSemana"></canvas>
      </div>
      <div class="chart-card">
        <h5>Vendas (R$) - Últimos 7 dias</h5>
        <canvas id="graficoVendasSemana"></canvas>
      </div>
    </div>

    <div class="rank-section">
      <h5>🏅 Ranking de Clientes</h5>
      <table class="table table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Cliente</th>
            <th>Pedidos</th>
            <th>Total R$</th>
            <th>Ticket Médio</th>
          </tr>
        </thead>
        <tbody>
          <?php $rank = 1;
          while ($cli = $rankingClientes->fetch_assoc()): ?>
            <tr>
              <td><?= $rank++ ?></td>
              <td><?= htmlspecialchars($cli['nome_cliente']) ?></td>
              <td><?= $cli['pedidos'] ?></td>
              <td>R$ <?= number_format($cli['total_gasto'], 2, ',', '.') ?></td>
              <td>R$ <?= number_format($cli['ticket_medio'], 2, ',', '.') ?></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>


  </div>

  <audio id="alertaSom" src="audios/alerta.mp3" preload="auto"></audio>
  <script>
    new Chart(document.getElementById('graficoPedidos').getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Entregues', 'Pendentes'],
        datasets: [{ data: [<?= $entregues ?>, <?= $pendentes ?>], backgroundColor: ['#28a745', '#ffc107'] }]
      },
      options: { plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('graficoPedidosSemana'), {
      type: 'line',
      data: {
        labels: <?= json_encode($labelsDias) ?>,
        datasets: [{ label: 'Pedidos', data: <?= json_encode($dataPedidos) ?>, borderColor: '#e53935', backgroundColor: 'rgba(229,57,53,0.1)', fill: true, tension: 0.3 }]
      },
      options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('graficoVendasSemana'), {
      type: 'bar',
      data: {
        labels: <?= json_encode($labelsDias) ?>,
        datasets: [{ label: 'Vendas (R$)', data: <?= json_encode($dataVendas) ?>, backgroundColor: '#43a047' }]
      },
      options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });


    const btnTopo = document.getElementById("btnTopo");
    window.onscroll = function () {
      if (document.body.scrollTop > 150 || document.documentElement.scrollTop > 150) {
        btnTopo.style.display = "block";
      } else {
        btnTopo.style.display = "none";
      }
    };
    function voltarAoTopo() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }




    let timeoutMenu;

    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const toggleBtn = document.getElementById('menuToggle');

      sidebar.classList.add('show');
      toggleBtn.style.display = 'none';

      // Cancela qualquer timeout antigo
      clearTimeout(timeoutMenu);

      // Fecha automaticamente após 5 segundos
      timeoutMenu = setTimeout(() => {
        closeSidebar();
      }, 5000);
    }

    // Fecha sidebar e mostra botão
    function closeSidebar() {
      const sidebar = document.getElementById('sidebar');
      const toggleBtn = document.getElementById('menuToggle');

      sidebar.classList.remove('show');
      toggleBtn.style.display = 'block';
    }

    // Detecta clique fora da sidebar
    document.addEventListener('click', function (event) {
      const sidebar = document.getElementById('sidebar');
      const toggleBtn = document.getElementById('menuToggle');

      // Só fecha se estiver visível e o clique for fora da sidebar
      if (
        sidebar.classList.contains('show') &&
        !sidebar.contains(event.target) &&
        event.target !== toggleBtn
      ) {
        clearTimeout(timeoutMenu); // para o timeout também
        closeSidebar();
      }
    });

  </script>
</body>

</html>