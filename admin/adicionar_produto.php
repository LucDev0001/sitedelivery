<?php
session_start();
include 'conexao.php';

// Verifica se está editando
$id_editar = isset($_GET['editar']) ? intval($_GET['editar']) : 0;

$produto = [
  'nome' => '',
  'descricao' => '',
  'preco' => '',
  'categoria_id' => '',
  'imagem' => '',
  'estoque' => 1
];

// Se estiver editando, busca o produto
if ($id_editar > 0) {
  $res = $conn->query("SELECT * FROM produtos WHERE id = $id_editar");
  if ($res && $res->num_rows > 0) {
    $produto = $res->fetch_assoc();
  }
}

// Busca categorias e produtos
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nome ASC");
$produtos_categoria = [];
$produtos = $conn->query("SELECT * FROM produtos ORDER BY nome ASC");
while ($p = $produtos->fetch_assoc()) {
  $produtos_categoria[$p['categoria_id']][] = $p;
}

// Processamento do Formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $conn->real_escape_string($_POST['nome']);
  $descricao = $conn->real_escape_string($_POST['descricao']);
  $preco = floatval($_POST['preco']);
  $categoria_id = intval($_POST['categoria_id']);
  $estoque = isset($_POST['estoque']) ? 1 : 0;
  $imagem = $produto['imagem'];

  if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
    $imagem = 'img_' . uniqid() . '.' . strtolower($ext);
    move_uploaded_file($_FILES['imagem']['tmp_name'], 'imagens/' . $imagem);
  }

  if ($id_editar > 0) {
    $stmt = $conn->prepare("UPDATE produtos SET nome=?, descricao=?, preco=?, categoria_id=?, imagem=?, estoque=? WHERE id=?");
    $stmt->bind_param("ssdssii", $nome, $descricao, $preco, $categoria_id, $imagem, $estoque, $id_editar);
  } else {
    $stmt = $conn->prepare("INSERT INTO produtos (nome, descricao, preco, categoria_id, imagem, estoque, visivel) VALUES (?, ?, ?, ?, ?, ?, 1)");
    $stmt->bind_param("ssdssi", $nome, $descricao, $preco, $categoria_id, $imagem, $estoque);
  }
  $stmt->execute();

  $produto_id = $id_editar ?: $conn->insert_id;

  // Deleta antigos grupos e complementos
  $conn->query("DELETE FROM grupos_complementos WHERE produto_id = $produto_id");
  $conn->query("DELETE FROM complementos_produto WHERE produto_id = $produto_id");

  // Salva grupos e itens selecionados
  if (!empty($_POST['grupo_nome'])) {
    foreach ($_POST['grupo_nome'] as $index => $grupo_nome) {
      $grupo_nome = $conn->real_escape_string($grupo_nome);
      $obrigatorio = isset($_POST['grupo_obrigatorio'][$index]) ? 1 : 0;
      $minimo = intval($_POST['grupo_minimo'][$index]);
      $maximo = intval($_POST['grupo_maximo'][$index]);

      // 1. Primeiro salva o grupo
      $conn->query("INSERT INTO grupos_complementos (produto_id, nome_grupo, obrigatorio, minimo, maximo) 
                  VALUES ($produto_id, '$grupo_nome', $obrigatorio, $minimo, $maximo)");
      $grupo_id = $conn->insert_id;

      // 2. Depois salva os itens do grupo
      if (!empty($_POST['grupo_itens'][$index])) {
        foreach ($_POST['grupo_itens'][$index] as $complemento_id) {
          $complemento_id = intval($complemento_id);
          $preco_adicional = isset($_POST['grupo_precos'][$index][$complemento_id]) ? floatval($_POST['grupo_precos'][$index][$complemento_id]) : 0.00;

          $conn->query("INSERT INTO complementos_produto (produto_id, grupo_id, complemento_id, preco_adicional) 
                      VALUES ($produto_id, $grupo_id, $complemento_id, $preco_adicional)");
        }
      }
    }
  }


  $_SESSION['mensagem_categoria'] = '✅ Produto salvo com sucesso!';
  header('Location: gerenciar_cardapio.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $id_editar ? 'Editar Produto' : 'Adicionar Produto' ?> - Fome Burguer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .preview-img {
      max-width: 200px;
      max-height: 200px;
      margin-top: 10px;
      border-radius: 8px;
    }
  </style>
</head>

<body>

  <div class="container my-5">
    <a href="gerenciar_cardapio.php" class="btn btn-outline-danger mb-4">&larr; Voltar</a>
    <h3 class="text-danger mb-4"><?= $id_editar ? '✏️ Editar Produto' : '➕ Novo Produto' ?></h3>

    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="categoria_id" value="<?= htmlspecialchars($produto['categoria_id']) ?>">

      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" required class="form-control" maxlength="100"
          value="<?= htmlspecialchars($produto['nome']) ?>">
      </div>

      <div class="mb-3">
        <label class="form-label">Categoria</label>
        <select name="categoria_id" class="form-select" required>
          <option value="">Selecione a categoria</option>
          <?php foreach (iterator_to_array($categorias) as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $produto['categoria_id'] == $c['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" required class="form-control"
          rows="3"><?= htmlspecialchars($produto['descricao']) ?></textarea>
      </div>


      <div class="mb-3">
        <label class="form-label">Preço</label>
        <input type="number" step="0.01" name="preco" required class="form-control"
          value="<?= htmlspecialchars($produto['preco']) ?>">
      </div>

      <div class="mb-4">
        <label class="form-label">Grupos de Complementos</label>
        <div id="grupos-container"></div>
        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="adicionarGrupo()">+ Adicionar
          Grupo</button>
      </div>

      <div class="mb-4">
        <label class="form-label">Imagem</label>
        <input type="file" name="imagem" class="form-control">
        <?php if (!empty($produto['imagem'])): ?>
          <img src="imagens/<?= htmlspecialchars($produto['imagem']) ?>" class="preview-img mt-2">
        <?php else: ?>
          <img src="imagens/LogoLoja.png" class="preview-img mt-2">
        <?php endif; ?>
      </div>

      <div class="form-check form-switch mb-4">
        <input class="form-check-input" type="checkbox" name="estoque" <?= $produto['estoque'] ? 'checked' : '' ?>>
        <label class="form-check-label">Produto disponível em estoque</label>
      </div>

      <div class="d-flex gap-3">
        <a href="gerenciar_cardapio.php" class="btn btn-outline-secondary">Cancelar</a>
        <button type="submit" class="btn btn-danger">Salvar</button>
      </div>
    </form>
  </div>

  <script>
    const categorias = <?= json_encode(iterator_to_array($categorias)) ?>;
    const produtos_categoria = <?= json_encode($produtos_categoria) ?>;

    function adicionarGrupo() {
      const container = document.getElementById('grupos-container');
      const index = container.children.length;

      const div = document.createElement('div');
      div.className = 'border rounded p-3 mb-3';

      div.innerHTML = `
    <div class="mb-2">
      <label>Nome do Grupo</label>
      <input type="text" name="grupo_nome[]" class="form-control" required placeholder="Ex: Escolha seu sanduíche">
    </div>
    <div class="form-check form-switch mb-2">
      <input class="form-check-input" type="checkbox" name="grupo_obrigatorio[]">
      <label class="form-check-label">Obrigatório</label>
    </div>
    <div class="row mb-2">
      <div class="col">
        <label>Mínimo</label>
        <input type="number" name="grupo_minimo[]" class="form-control">
      </div>
      <div class="col">
        <label>Máximo</label>
        <input type="number" name="grupo_maximo[]" class="form-control">
      </div>
    </div>
    <div class="mb-2">
      <label>Categoria para Itens</label>
      <select class="form-select" onchange="listarItensCategoria(this, ${index})">
        <option value="">Selecione a categoria</option>
        ${categorias.map(c => `<option value="${c.id}">${c.nome}</option>`).join('')}
      </select>
    </div>
    <div id="itens-grupo-${index}" class="mt-3"></div>
  `;

      container.appendChild(div);
    }

    function listarItensCategoria(select, index) {
      const categoriaId = select.value;
      const itensContainer = document.getElementById(`itens-grupo-${index}`);

      if (!categoriaId || !produtos_categoria[categoriaId]) {
        itensContainer.innerHTML = '';
        return;
      }

      const produtos = produtos_categoria[categoriaId];
      let html = '<div class="form-check mb-2"><input type="checkbox" onclick="selecionarTodos(' + index + ')"> Selecionar Todos</div>';

      produtos.forEach(p => {
        html += `
      <div class="row mb-2 align-items-center">
        <div class="col-auto">
          <input class="form-check-input" type="checkbox" name="grupo_itens[${index}][]" value="${p.id}">
        </div>
        <div class="col">
          <label class="form-check-label">${p.nome}</label>
        </div>
        <div class="col">
          <input type="number" step="0.01" placeholder="+ R$" class="form-control form-control-sm" 
            name="grupo_precos[${index}][${p.id}]">
        </div>
      </div>
    `;
      });

      itensContainer.innerHTML = html;
    }

    function selecionarTodos(index) {
      const container = document.getElementById(`itens-grupo-${index}`);
      const checkboxes = container.querySelectorAll("input[type='checkbox']");
      checkboxes.forEach(cb => cb.checked = true);
    }
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>