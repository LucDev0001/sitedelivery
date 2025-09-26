<?php
include 'conexao.php';
$pendentes = $conn->query("SELECT COUNT(*) AS total FROM pedidos WHERE status = 'pendente'")->fetch_assoc()['total'];
echo json_encode(['pendentes' => $pendentes]);

