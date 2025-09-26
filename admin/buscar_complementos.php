<?php
include 'conexao.php';

$id = intval($_GET['id'] ?? 0);
$resultado = [];

$grupos = $conn->query("SELECT * FROM grupos_complementos WHERE produto_id = $id");

while ($g = $grupos->fetch_assoc()) {
  $grupo_id = $g['id'];

  // Busca complementos desse grupo, agora trazendo também o preco_adicional
  $itens_query = $conn->query("
    SELECT p.nome, cp.preco_adicional
    FROM complementos_produto cp
    JOIN produtos p ON p.id = cp.complemento_id
    WHERE cp.grupo_id = $grupo_id
  ");

  $itens = [];
  while ($item = $itens_query->fetch_assoc()) {
    $itens[] = [
      'nome' => $item['nome'],
      'preco_adicional' => (float) $item['preco_adicional'] // <-- agora enviamos o preço extra
    ];
  }

  $resultado[] = [
    'nome_grupo' => $g['nome_grupo'],
    'obrigatorio' => (int) $g['obrigatorio'],
    'minimo' => (int) $g['minimo'],
    'maximo' => (int) $g['maximo'],
    'itens' => $itens
  ];
}

header('Content-Type: application/json');
echo json_encode($resultado);
?>