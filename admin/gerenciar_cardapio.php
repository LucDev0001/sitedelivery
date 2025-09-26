<?php



session_start();
$mensagemCategoria = $_SESSION['mensagem_categoria'] ?? '';
$corCategoria = $_SESSION['cor_categoria'] ?? '#28a745';
unset($_SESSION['mensagem_categoria'], $_SESSION['cor_categoria']);

include 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['acao']) && $_POST['acao'] === 'excluir' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $conn->query("DELETE FROM produtos WHERE id = $id");
    echo json_encode(['status' => 'excluido']);
    exit;
  }

  if (isset($_POST['acao']) && $_POST['acao'] === 'duplicar' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $p = $conn->query("SELECT * FROM produtos WHERE id = $id")->fetch_assoc();
    $stmt = $conn->prepare("INSERT INTO produtos (nome, preco, imagem, categoria_id, visivel) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdsii", $p['nome'], $p['preco'], $p['imagem'], $p['categoria_id'], $p['visivel']);
    $stmt->execute();
    echo json_encode(['status' => 'duplicado']);
    exit;
  }
}


if (isset($_GET['toggle']) && isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $toggle = intval($_GET['toggle']);
  $conn->query("UPDATE produtos SET visivel = $toggle WHERE id = $id");
  header("Location: gerenciar_cardapio.php");
  exit;
}

$filtro_nome = isset($_GET['filtro_nome']) ? trim($_GET['filtro_nome']) : '';
$filtro_categoria = isset($_GET['filtro_categoria']) ? intval($_GET['filtro_categoria']) : 0;

$where = "WHERE 1=1";
if ($filtro_nome !== '') {
  $nome = $conn->real_escape_string($filtro_nome);
  $where .= " AND p.nome LIKE '%$nome%'";
}
if ($filtro_categoria > 0) {
  $where .= " AND p.categoria_id = $filtro_categoria";
}

$produtos = $conn->query("SELECT p.*, c.nome AS categoria_nome FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id $where ORDER BY c.nome, p.nome");
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nome");

$contagemPorCategoria = [];
foreach ($conn->query("SELECT c.nome, COUNT(*) as total FROM produtos p JOIN categorias c ON p.categoria_id = c.id GROUP BY c.nome") as $linha) {
  $contagemPorCategoria[$linha['nome']] = $linha['total'];
}

if ($mensagemCategoria) {
  echo "<script>
    window.addEventListener('DOMContentLoaded', () => {
      const toast = document.createElement('div');
      toast.className = 'toast-alert';
      toast.style.background = '$corCategoria';
      toast.style.color = '#fff';
      toast.style.padding = '12px 16px';
      toast.style.borderRadius = '8px';
      toast.style.boxShadow = '0 2px 8px rgba(0,0,0,0.2)';
      toast.style.marginBottom = '10px';
      toast.innerText = '$mensagemCategoria';
      document.body.appendChild(toast);
      setTimeout(() => toast.remove(), 3000);
    });
  </script>";
}
?>
<!-- O restante do HTML permanece como estava -->

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cardápio</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
  body {
      background:white;
      font-family: 'Segoe UI', sans-serif;
    }

.alert-sucesso{
  display: none;
  position: fixed;
  top: 20px;
  right: 20px;
  background: #28a745;
  color: #fff;
  padding: 10px 16px;
  border-radius: 6px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  z-index: 9999;
}
    .produto-item, .coluna-titulo {
      display: grid;
      grid-template-columns: 1fr 120px 150px 80px;
      align-items: center;
      gap: 10px;
    }
    .produto-item {
      background: white;
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }
    .produto-info {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .produto-info img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border-radius: 12px;
    }
    .produto-nome {
      font-weight: 600;
      font-size: 16px;
    }
    .produto-preco input {
      border: 1px solid #ccc;
      border-radius: 8px;
      padding: 6px 10px;
      width: 100%;
      text-align: center;
      background: white;
    }
    .status-toggle {
      display: flex;
      align-items: center;
      gap: 10px;
      white-space: nowrap;
    }
    .form-check-input:checked {
      background-color: #28a745;
      border-color: #28a745;
    }
    .menu-wrapper {
      position: relative;
    }
    .btn-acoes {
      background: transparent;
      border: none;
      font-size: 20px;
      color: #e53935;
    }
    .menu-acoes {
      position: absolute;
      top: 35px;
      right: 0;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      display: none;
      min-width: 140px;
      z-index: 10;
    }
    .menu-acoes a {
      display: block;
      padding: 10px 12px;
      font-size: 14px;
      color: #333;
      text-decoration: none;
      border-bottom: 1px solid #eee;
    }
    .menu-acoes a:last-child {
      border-bottom: none;
    }
    .menu-acoes a:hover {
      background: #f8f8f8;
    }
    .categoria-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 30px;
      margin-bottom: 10px;
      flex-wrap: wrap;
      gap: 10px;
    }
    .coluna-titulo {
      font-weight: bold;
      font-size: 14px;
      color: #555;
      margin-bottom: 6px;
      padding: 0 10px;
    }
    @media (max-width: 768px) {
      .produto-item, .coluna-titulo {
        grid-template-columns: 1fr;
      }
    }

  #toastContainer {
  position: fixed;
  top: 20px;
  right: 20px;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  gap: 10px;
  max-width: 300px;
  }
  .toast-alert {
  animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to   { opacity: 1; transform: translateY(0); }
}

  </style>
</head>
<body>

<?php if ($mensagemCategoria): ?>
  <script>
    window.addEventListener('DOMContentLoaded', () => {
      const toast = document.createElement('div');
      toast.className = 'toast-alert';
      toast.style.background = '<?= $corCategoria ?>';
      toast.style.color = '#fff';
      toast.style.padding = '12px 16px';
      toast.style.borderRadius = '8px';
      toast.style.boxShadow = '0 2px 8px rgba(0,0,0,0.2)';
      toast.style.marginBottom = '10px';
      toast.innerText = "<?= $mensagemCategoria ?>";
      document.getElementById('toastContainer').appendChild(toast);
      setTimeout(() => toast.remove(), 3000);
    });
  </script>
<?php endif; ?>


<div id="toastContainer"></div>



<div class="container py-4">
<a href="index.php" class="btn btn-outline-danger ms-4 mt-3 mb-2">← Voltar para o Painel</a>
<div class="alert-sucesso" id="alertSucesso" style="display:none;"> 
</div>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-danger m-0">🍔 Cardápio</h3>
    
    <a href="adicionar_categoria.php" class="btn btn-outline-danger">+ Adicionar Categoria</a>
  </div>

  <form class="row g-2 mb-4" method="GET">
    <div class="col-md-6">
      <input type="text" name="filtro_nome" value="<?= htmlspecialchars($filtro_nome) ?>" class="form-control" placeholder="Buscar por nome...">
    </div>
    <div class="col-md-4">
      <select name="filtro_categoria" class="form-select">
        <option value="0">Todas as categorias</option>
        <?php foreach ($categorias as $cat): ?>
          <option value="<?= $cat['id'] ?>" <?= $filtro_categoria == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['nome']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2 d-flex gap-1 flex-column flex-md-row">
  <button class="btn btn-danger w-100" type="submit">Filtrar</button>
  <a href="gerenciar_cardapio.php" class="btn btn-outline-secondary w-100">Limpar</a>
</div>

  </form>

  <?php
// Recuperar categorias e produtos com filtro aplicado corretamente
$where = "WHERE 1=1";
$filtro_nome = isset($_GET['filtro_nome']) ? trim($_GET['filtro_nome']) : '';
$filtro_categoria = isset($_GET['filtro_categoria']) ? intval($_GET['filtro_categoria']) : 0;

if ($filtro_nome !== '') {
  $nome = $conn->real_escape_string($filtro_nome);
  $where .= " AND p.nome LIKE '%$nome%'";
}
if ($filtro_categoria > 0) {
  $where .= " AND p.categoria_id = $filtro_categoria";
}

$produtosPorCategoria = [];
$produtosQuery = $conn->query("SELECT p.*, c.nome AS categoria_nome FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id $where ORDER BY c.nome, p.nome");
while ($p = $produtosQuery->fetch_assoc()) {
  $catId = $p['categoria_id'];
  $produtosPorCategoria[$catId][] = $p;
}

$categoriasQuery = $conn->query("SELECT * FROM categorias ORDER BY nome ASC");
$categorias = [];
while ($c = $categoriasQuery->fetch_assoc()) {
  $categorias[] = $c;
}

if ($filtro_nome && $filtro_categoria === 0) {
  $categorias = [];
  foreach ($produtosPorCategoria as $catId => $produtos) {
    $categoriaInfo = $conn->query("SELECT * FROM categorias WHERE id = $catId")->fetch_assoc();
    if ($categoriaInfo) $categorias[] = $categoriaInfo;
  }
} elseif ($filtro_categoria > 0) {
  $categoriaInfo = $conn->query("SELECT * FROM categorias WHERE id = $filtro_categoria")->fetch_assoc();
  $categorias = $categoriaInfo ? [$categoriaInfo] : [];
}

if (empty($categorias)) {
  echo "<div class='alert alert-warning text-center'>Nenhum produto encontrado com os filtros aplicados.</div>";
}

foreach ($categorias as $cat):
  $catId = $cat['id'];
  $catNome = $cat['nome'];
  $produtos = $produtosPorCategoria[$catId] ?? [];
  $total = count($produtos);
  echo "<div class='categoria-header' style=\"color: black; border-radius: 10px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center;\">
  <div style='display: flex; align-items: center; gap: 10px;'>
    <h5 class='mb-0'><strong>$catNome</strong> <small style='color:black;'>($total produto(s))</small></h5>
    <a href='adicionar_produto.php?categoria=$catId' class='btn btn-outline-success btn-sm'>+ Adicionar Item</a>
  </div>
  <div class='menu-wrapper'>

    <button class='btn-acoes' onclick='toggleMenu(this)' type='button'><i class='bi bi-three-dots-vertical'></i></button>
    <div class='menu-acoes'>
      <a href=\"adicionar_categoria.php?editar=$catId\">✏️ Editar Categoria</a>
      <a href=\"excluir_categoria.php?id=$catId\" onclick=\"return confirm('Deseja realmente excluir esta categoria?')\">❌ Excluir Categoria</a>
    </div>
  </div>
</div>";


  echo "<div class='coluna-titulo'><div>Item</div><div>Preço</div><div>Status</div><div>Ações</div></div><div class='mb-3'>";

  foreach ($produtos as $p):
    $checkboxStatus = $p['visivel'] ? 'checked' : '';
    $toggleUrl = "?toggle=" . ($p['visivel'] ? 0 : 1) . "&id=" . $p['id'];
    echo "<div class='produto-item'>
      <div class='produto-info'>
        <img src='imagens/" . htmlspecialchars($p['imagem']) . "' alt='" . htmlspecialchars($p['nome']) . "'>
        <div class='produto-nome'>" . htmlspecialchars($p['nome']) . "</div>
      </div>
      <div class='produto-preco'>
        <form method='POST' style='display: flex; gap: 4px;'>
          <input type='hidden' name='produto_id' value='" . $p['id'] . "'>
          <input type='text' name='novo_preco' value='" . number_format($p['preco'], 2, ',', '.') . "' class='form-control form-control-sm'>
          <button type='submit' class='btn btn-outline-success btn-sm'>💾</button>
        </form>
      </div>
      <div class='status-toggle'>
        <span>" . ($p['visivel'] ? 'Ativado' : 'Desativado') . "</span>
        <div class='form-check form-switch'>
          <input class='form-check-input' type='checkbox' onchange=\"window.location.href='$toggleUrl'\" $checkboxStatus>
        </div>
      </div>
      <div class='menu-wrapper'>
        <button class='btn-acoes' onclick='toggleMenu(this)' type='button'><i class='bi bi-three-dots-vertical'></i></button>
        <div class='menu-acoes'>
          <a href='adicionar_produto.php?editar=" . $p['id'] . "'>✏️ Editar</a>
          <a href='excluir_produto.php?id=" . $p['id'] . "' onclick=\"return confirm('Deseja realmente excluir este produto?')\">❌ Excluir</a>
          <a href='duplicar_produto.php?id=" . $p['id'] . "'>🔄 Duplicar</a>
        </div>
      </div>
    </div>";
  endforeach;

  echo "</div>";
endforeach;
?>


<script>
  function toggleMenu(btn) {
  document.querySelectorAll('.menu-acoes').forEach(menu => menu.style.display = 'none');
  const menu = btn.nextElementSibling;
  menu.style.display = 'block';
}

document.addEventListener('click', function (e) {
  if (!e.target.closest('.menu-wrapper')) {
    document.querySelectorAll('.menu-acoes').forEach(menu => menu.style.display = 'none');
  }
});

function mostrarAlertaToast(mensagem, cor = '#28a745', tempo = 3000) {
  const container = document.getElementById('toastContainer');
  const toast = document.createElement('div');
  toast.className = 'toast-alert';
  toast.style.backgroundColor = cor;
  toast.style.color = '#fff';
  toast.style.padding = '12px 16px';
  toast.style.borderRadius = '8px';
  toast.style.boxShadow = '0 2px 8px rgba(0,0,0,0.2)';
  toast.style.display = 'flex';
  toast.style.justifyContent = 'space-between';
  toast.style.alignItems = 'center';
  toast.style.animation = 'fadeIn 0.3s ease';
  toast.innerHTML = `
    <span style="flex:1">${mensagem}</span>
    <button onclick="this.parentElement.remove()" style="
      background: none;
      border: none;
      color: white;
      font-size: 18px;
      margin-left: 12px;
      cursor: pointer;">&times;</button>
  `;
  container.appendChild(toast);
  setTimeout(() => {
    if (toast.parentElement) toast.remove();
  }, tempo);
}
document.querySelectorAll('.menu-acoes a').forEach(link => {
  const href = link.getAttribute('href');

  if (href.includes('excluir_produto.php') || href.includes('duplicar_produto.php')) {
    link.addEventListener('click', async function (e) {
      e.preventDefault();
      const acao = href.includes('excluir') ? 'excluir' : 'duplicar';
      const id = new URLSearchParams(href.split('?')[1]).get('id');

      if (acao === 'excluir' && !confirm('Deseja realmente excluir este produto?')) return;

      const formData = new FormData();
      formData.append('acao', acao);
      formData.append('id', id);

      const res = await fetch('gerenciar_cardapio.php', {
        method: 'POST',
        body: formData
      });

      const data = await res.json();

      if (data.status === 'excluido' || data.status === 'duplicado') {
        const mensagem = data.status === 'excluido'
          ? '❌ Produto excluído!'
          : '✅ Produto duplicado!';
        const cor = data.status === 'excluido' ? '#c62828' : '#28a745';
        mostrarAlertaToast(mensagem, cor);
        setTimeout(() => location.reload(), 1500);
      }
    });
  }
});


document.querySelectorAll('.form-check-input[type=checkbox]').forEach(input => {
  input.addEventListener('change', async function () {
    const urlParams = new URLSearchParams(
      this.closest('.produto-item')
        .querySelector('.btn-acoes')
        .nextElementSibling
        .querySelector('a').href.split('?')[1]
    );

    const id = urlParams.get('id');
    const formData = new FormData();
    formData.append('acao', 'visibilidade');
    formData.append('id', id);
    formData.append('novo_status', this.checked ? 1 : 0);

    const res = await fetch('', { method: 'POST', body: formData });
    const data = await res.json();

    if (data.status === 'visibilidade') {
      mostrarAlertaToast('✅ Visibilidade atualizada!', '#ffc107');
    }
  });
});
</script>
</body>
</html>