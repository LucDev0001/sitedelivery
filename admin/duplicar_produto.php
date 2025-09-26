<?php
session_start();
include 'conexao.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $produto = $conn->query("SELECT * FROM produtos WHERE id = $id")->fetch_assoc();

  if ($produto) {
    $nome = $produto['nome'] . ' (Cópia)';
    $descricao = $produto['descricao'];
    $preco = $produto['preco'];
    $categoria_id = $produto['categoria_id'];
    $imagem = $produto['imagem'];
    $estoque = $produto['estoque'];
    $visivel = $produto['visivel'];

    $stmt = $conn->prepare("INSERT INTO produtos (nome, descricao, preco, categoria_id, imagem, estoque, visivel) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdssii", $nome, $descricao, $preco, $categoria_id, $imagem, $estoque, $visivel);
    $stmt->execute();

    $_SESSION['mensagem_categoria'] = '✅ Produto duplicado com sucesso!';
    $_SESSION['cor_categoria'] = '#28a745';
  }
}

header('Location: gerenciar_cardapio.php');
exit;
?>
