<?php
include 'conexao.php';

// Buscar apenas os pedidos recentemente entregues e que ainda não foram avisados
$entregues = $conn->query("SELECT id, nome_cliente FROM pedidos WHERE status = 'entregue' ORDER BY data_pedido DESC");

$dados = [];

while ($pedido = $entregues->fetch_assoc()) {
    $dados[] = [
        'id' => $pedido['id'],
        'nome_cliente' => $pedido['nome_cliente']
    ];
}

header('Content-Type: application/json');
echo json_encode($dados);
?>