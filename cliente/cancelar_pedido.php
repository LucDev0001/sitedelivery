<?php
session_start();
include '../admin/conexao.php';

if (!isset($_SESSION['cliente_id'])) {
    echo json_encode(['status' => 'erro', 'msg' => 'Você não está logado.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $pedido_id = intval($_POST['id']);
    $cliente_id = intval($_SESSION['cliente_id']);

    // Atualizar o pedido para "cancelado" somente se for do mesmo cliente
    $query = "UPDATE pedidos SET status = 'cancelado' WHERE id = $pedido_id AND cliente_id = $cliente_id";

    if ($conn->query($query)) {
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode(['status' => 'erro', 'msg' => 'Erro ao cancelar o pedido.']);
    }
} else {
    echo json_encode(['status' => 'erro', 'msg' => 'Requisição inválida.']);
}
?>