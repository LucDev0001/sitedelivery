<?php
session_start();
include 'conexao.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  $produtos = $conn->query("SELECT COUNT(*) as total FROM produtos WHERE categoria_id = $id")->fetch_assoc()['total'];

  if ($produtos > 0) {
    $_SESSION['mensagem_categoria'] = '❌ Não é possível excluir uma categoria com produtos cadastrados.';
    $_SESSION['cor_categoria'] = '#c62828';
    header("Location: gerenciar_cardapio.php");
    exit;
  }

  $conn->query("DELETE FROM categorias WHERE id = $id");

  $_SESSION['mensagem_categoria'] = '✅ Categoria excluída com sucesso!';
  $_SESSION['cor_categoria'] = '#28a745';
  header("Location: gerenciar_cardapio.php");
  exit;
} else {
  $_SESSION['mensagem_categoria'] = '❌ ID inválido.';
  $_SESSION['cor_categoria'] = '#c62828';
  header("Location: gerenciar_cardapio.php");
  exit;
}
?>
