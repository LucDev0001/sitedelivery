<?php
session_start();
include 'conexao.php';



if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}

// Atualizar status (ativar/desativar)
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $atual = $conn->query("SELECT ativo FROM anuncios WHERE id = $id")->fetch_assoc()['ativo'] ?? 0;
    $novo = $atual ? 0 : 1;
    $conn->query("UPDATE anuncios SET ativo = $novo WHERE id = $id");
    header("Location: gerenciar_anuncios.php");
    exit;
}

// Excluir anúncio
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM anuncios WHERE id = $id");
    header("Location: gerenciar_anuncios.php");
    exit;
}

$anuncios = $conn->query("SELECT * FROM anuncios ORDER BY id DESC");

/// Preparar dados para o gráfico de vendas
$labels = [];
$vendas = [];

if ($anuncios) {
    foreach ($anuncios as $anuncio) {
        $labels[] = $anuncio['titulo'];
        $vendas[] = $anuncio['vendas'];
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Anúncios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-white">

    <div class="container mt-5">

        <a href="index.php" class="btn btn-outline-danger mb-4">&larr; Voltar para o Painel</a>
        <a href="criar_anuncio.php" class="btn btn-outline-danger mb-4">➕ Criar Novo Anúncio</a>

        <h2 class="text-danger mb-4">📢 Gerenciar Anúncios</h2>

        <div class="card mb-4 mx-auto" style="max-width: 400px;">
            <div class="card-body">
                <h5 class="text-center text-danger mb-3">Gráfico de Vendas</h5>
                <div style="height: 250px;">
                    <canvas id="graficoVendas"></canvas>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover bg-white">
                <thead class="table-danger">
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th>Imagem</th>
                        <th>Produto</th>
                        <th>Vendas</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($anuncios as $a): ?>
                        <tr>
                            <td><?= $a['id'] ?></td>
                            <td><?= htmlspecialchars($a['titulo']) ?></td>
                            <td><?php if (!empty($a['imagem'])): ?><img src="<?= $a['imagem'] ?>" width="80"><?php endif; ?>
                            </td>
                            <td><?= $a['produto_id'] ? $a['produto_id'] : '---' ?></td>
                            <td><?= $a['vendas'] ?></td>
                            <td>
                                <a href="?toggle=<?= $a['id'] ?>"
                                    class="btn btn-sm <?= $a['ativo'] ? 'btn-success' : 'btn-secondary' ?>">
                                    <?= $a['ativo'] ? 'Ativo' : 'Inativo' ?>
                                </a>
                            </td>
                            <td>
                                <a href="?delete=<?= $a['id'] ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Deseja excluir este anúncio?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

    <script>
        const ctx = document.getElementById('graficoVendas').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [{
                    label: 'Vendas',
                    data: <?= json_encode($vendas) ?>,
                    backgroundColor: [
                        'rgba(229, 57, 53, 0.7)',
                        'rgba(244, 180, 0, 0.7)',
                        'rgba(67, 160, 71, 0.7)',
                        'rgba(30, 136, 229, 0.7)',
                        'rgba(142, 36, 170, 0.7)',
                        'rgba(255, 87, 34, 0.7)',
                        'rgba(0, 172, 193, 0.7)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    </script>

</body>

</html>