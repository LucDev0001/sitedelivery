<?php // cliente/autentica.php
session_start();
include '../admin/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $sql = "SELECT * FROM clientes WHERE email = '$email' LIMIT 1";
    $res = $conn->query($sql);

    if ($res->num_rows === 1) {
        $cliente = $res->fetch_assoc();

        if (password_verify($senha, $cliente['senha'])) {
            $_SESSION['cliente_id'] = $cliente['id'];
            $_SESSION['cliente'] = $cliente; // opcional: armazena todos os dados do cliente

            $redirect = $_POST['redirect'] ?? '';

            if ($redirect === 'finalizar') {
                header('Location: ../index.php?acao=finalizar_pedido');
            } else {
                header('Location: ../cliente/perfil.php');
            }
            exit;

        } else {
            echo "<script>alert('Senha incorreta.');window.history.back();</script>";
        }
    } else {
        echo "<script>alert('E-mail não encontrado.');window.history.back();</script>";
    }
} else {
    header('Location: ../login_cliente.php');
    exit;
}