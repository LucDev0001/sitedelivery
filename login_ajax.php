<?php
session_start();
require_once "admin/conexao.php"; // Aqui você está puxando o $conn

$dados = json_decode(file_get_contents("php://input"), true);
$email = $dados['email'] ?? '';
$senha = $dados['senha'] ?? '';

// Prepara e executa a consulta usando mysqli
$stmt = $conn->prepare("SELECT * FROM clientes WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();
$cliente = $resultado->fetch_assoc();

if ($cliente && password_verify($senha, $cliente['senha'])) {
    $_SESSION['cliente'] = $cliente;
    echo json_encode(["sucesso" => true]);
} else {
    echo json_encode(["sucesso" => false]);
}
