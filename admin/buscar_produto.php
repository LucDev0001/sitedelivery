<?php
include 'conexao.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = $conn->query("SELECT id, nome, preco FROM produtos WHERE id = $id AND visivel = 1");

    if ($query && $query->num_rows > 0) {
        echo json_encode($query->fetch_assoc());
    } else {
        echo json_encode(null);
    }
}
?>