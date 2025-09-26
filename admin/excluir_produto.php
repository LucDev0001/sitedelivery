<?php
session_start();
include 'conexao.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conn->query("DELETE FROM produtos WHERE id = $id");

  $_SESSION['mensagem_categoria'] = '❌ Produto excluído com sucesso!';
  $_SESSION['cor_categoria'] = '#dc3545';
}

header('Location: gerenciar_cardapio.php');
exit;
?>
