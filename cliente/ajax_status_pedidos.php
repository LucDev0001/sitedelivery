<?php
session_start();
include '../admin/conexao.php';

header('Content-Type: application/json');

if (!isset($_SESSION['cliente_id'])) {
    echo json_encode([]);
    exit;
}

$cliente_id = intval($_SESSION['cliente_id']);

// Se for para confirmar a entrega
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id']) && $_POST['acao'] === 'confirmar_recebido') {
    $pedido_id = intval($_POST['id']);
    $conn->query("UPDATE pedidos SET status = 'entregue' WHERE id = $pedido_id AND cliente_id = $cliente_id");
    echo $conn->affected_rows > 0 ? 'ok' : 'erro';
    exit;
}

// Listar os pedidos
$pedidos = [];

$result = $conn->query("
    SELECT id, data_pedido, status, produtos, total
    FROM pedidos
    WHERE cliente_id = $cliente_id
    ORDER BY data_pedido DESC
");

while ($pedido = $result->fetch_assoc()) {
    $pedidos[] = [
        'id' => $pedido['id'],
        'data_pedido' => $pedido['data_pedido'],
        'status' => $pedido['status'],
        'produtos' => $pedido['produtos'],
        'total' => $pedido['total']
    ];
}

echo json_encode($pedidos);
?>