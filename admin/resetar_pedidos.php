<?php
include 'conexao.php';
$conn->query("DELETE FROM pedidos");
$conn->query("ALTER TABLE pedidos AUTO_INCREMENT = 1");
header("Location: index.php");
exit;
