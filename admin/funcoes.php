<?php
function obterCliente($conn, $cliente_id)
{
    $stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
    $stmt->bind_param('i', $cliente_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

function obterUltimoPedido($conn, $cliente_id)
{
    $stmt = $conn->prepare("SELECT status FROM pedidos WHERE cliente_id = ? ORDER BY data_pedido DESC LIMIT 1");
    $stmt->bind_param('i', $cliente_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['status'] ?? null;
}

function obterProdutosRecomendados($conn, $cliente_id, $nome_cliente)
{
    $stmt = $conn->prepare("
    SELECT DISTINCT p.id, p.nome, p.preco, p.imagem
    FROM pedidos ped
    INNER JOIN itens_pedido ip ON ip.pedido_id = ped.id
    INNER JOIN produtos p ON p.id = ip.produto_id
    WHERE ped.cliente_id = ? OR ped.nome_cliente = ?
    ORDER BY ped.data_pedido DESC LIMIT 10
  ");
    $stmt->bind_param('is', $cliente_id, $nome_cliente);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
