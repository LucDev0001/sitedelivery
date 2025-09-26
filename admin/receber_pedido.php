<?php
include 'conexao.php';

$data = json_decode(file_get_contents("php://input"), true);



if (!$data || !isset($data['nome'], $data['endereco'], $data['pagamento'], $data['produtos'], $data['total'], $data['cliente_id'])) {
    echo json_encode(['status' => 'erro', 'msg' => 'Dados incompletos']);
    exit;
}

$conn->begin_transaction();

try {
    // 1. Inserir o pedido
    $stmt = $conn->prepare("INSERT INTO pedidos (cliente_id, nome_cliente, endereco, bairro, pagamento, produtos, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pendente')");
    $stmt->bind_param(
        "isssssd",
        $data['cliente_id'],
        $data['nome'],
        $data['endereco'],
        $data['bairro'],   // <-- adicionar aqui o bairro
        $data['pagamento'],
        $data['produtos'],
        $data['total']
    );

    $stmt->execute();

    $pedido_id = $conn->insert_id;

    // 2. Inserir os itens do pedido
    $produtos_linha = explode("\n", $data['produtos']);
    foreach ($produtos_linha as $linha) {
        if (preg_match('/-\s*(.*?)\s+x(\d+)\s*=\s*R\$(\d+[\.,]?\d*)/', $linha, $matches)) {
            $produto_nome = trim($matches[1]);
            $quantidade = intval($matches[2]);
            $preco_unitario = floatval(str_replace(',', '.', $matches[3]));

            // Buscar ID do produto pelo nome
            $busca = $conn->prepare("SELECT id FROM produtos WHERE nome = ? LIMIT 1");
            $busca->bind_param("s", $produto_nome);
            $busca->execute();
            $result = $busca->get_result();

            if ($prod = $result->fetch_assoc()) {
                $produto_id = $prod['id'];
            } else {
                $produto_id = null; // Produto não encontrado
            }

            // Inserir item
            $insert_item = $conn->prepare("INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario, sabor_escolhido) VALUES (?, ?, ?, ?, '')");
            $insert_item->bind_param("iiid", $pedido_id, $produto_id, $quantidade, $preco_unitario);
            $insert_item->execute();
        }
    }

    $conn->commit();
    echo json_encode(['status' => 'ok']);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['status' => 'erro', 'msg' => $e->getMessage()]);
}
?>