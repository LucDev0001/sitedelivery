<?php
include 'conexao.php';

$statusAtual = $conn->query("SELECT valor FROM configuracoes WHERE chave = 'loja_aberta'")->fetch_assoc()['valor'];
$novoStatus = $statusAtual == '1' ? '0' : '1';

$conn->query("UPDATE configuracoes SET valor = '$novoStatus' WHERE chave = 'loja_aberta'");

header("Location: index.php");
exit;
