<?php
session_start();
include '../admin/conexao.php';

header('Content-Type: application/json');

if (!isset($_SESSION['cliente_id'])) {
    echo json_encode(['status' => null]);
    exit;
}

$cliente_id = intval($_SESSION['cliente_id']);

// Pegar apenas o último pedido
$result = $conn->query("
    SELECT status
    FROM pedidos
    WHERE cliente_id = $cliente_id
    ORDER BY data_pedido DESC
    LIMIT 1
");

if ($result && $result->num_rows > 0) {
    $pedido = $result->fetch_assoc();
    echo json_encode(['status' => $pedido['status']]);
} else {
    echo json_encode(['status' => null]);
}
?>