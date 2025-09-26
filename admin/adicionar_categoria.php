<?php
session_start();
include 'conexao.php';

$nome = '';
$editando = false;

if (isset($_GET['editar'])) {
  $editando = true;
  $id = intval($_GET['editar']);
  $categoria = $conn->query("SELECT * FROM categorias WHERE id = $id")->fetch_assoc();
  if ($categoria) {
    $nome = $categoria['nome'];
  } else {
    $_SESSION['mensagem_categoria'] = 'Categoria não encontrada!';
    $_SESSION['cor_categoria'] = '#c62828';
    header("Location: gerenciar_cardapio.php");
    exit;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome']);

  if ($editando) {
    $stmt = $conn->prepare("UPDATE categorias SET nome = ? WHERE id = ?");
    $stmt->bind_param("si", $nome, $id);
  } else {
    $stmt = $conn->prepare("INSERT INTO categorias (nome) VALUES (?)");
    $stmt->bind_param("s", $nome);
  }

  if ($stmt->execute()) {
    $_SESSION['mensagem_categoria'] = 'Categoria ' . ($editando ? 'atualizada' : 'cadastrada') . ' com sucesso!';
    $_SESSION['cor_categoria'] = '#28a745';
  } else {
    $_SESSION['mensagem_categoria'] = 'Erro ao salvar a categoria.';
    $_SESSION['cor_categoria'] = '#c62828';
  }

  header("Location: gerenciar_cardapio.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title><?= $editando ? 'Editar Categoria' : 'Nova Categoria' ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container py-4">
    <a href="gerenciar_cardapio.php" class="btn btn-outline-danger mb-3">← Voltar</a>
    <h3 class="text-danger mb-4"><?= $editando ? '✏️ Editar Categoria' : '➕ Nova Categoria' ?></h3>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Nome da Categoria</label>
        <input type="text" name="nome" class="form-control" required value="<?= htmlspecialchars($nome) ?>">
      </div>
      <button type="submit" class="btn btn-danger"><?= $editando ? 'Salvar Alterações' : 'Criar Categoria' ?></button>
    </form>
  </div>
</body>
</html>
