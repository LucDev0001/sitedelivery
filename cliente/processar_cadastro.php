<?php
// cliente/processar_cadastro.php
session_start();
include '../admin/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $conn->real_escape_string($_POST['nome']);
    $telefone = $conn->real_escape_string($_POST['telefone']);
    $email = $conn->real_escape_string($_POST['email']);
    $endereco = $conn->real_escape_string($_POST['endereco']);
    $bairro = $conn->real_escape_string($_POST['bairro']);
    $referencia = $conn->real_escape_string($_POST['referencia'] ?? '');
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // Verifica se já existe cadastro com esse e-mail
    $verifica = $conn->query("SELECT id FROM clientes WHERE email = '$email' LIMIT 1");
    if ($verifica->num_rows > 0) {
        echo "<script>alert('E-mail já cadastrado.'); window.history.back();</script>";
        exit;
    }

    // Agora insere o bairro também
    $sql = "INSERT INTO clientes (nome, telefone, email, endereco, bairro, referencia, senha)
            VALUES ('$nome', '$telefone', '$email', '$endereco', '$bairro', '$referencia', '$senha')";

    if ($conn->query($sql)) {
        $_SESSION['cliente_id'] = $conn->insert_id;
        $_SESSION['cliente_nome'] = $nome;
        header('Location: ../index.php?cadastro=ok');
        exit;

    } else {
        echo "<script>alert('Erro ao cadastrar.'); window.history.back();</script>";
    }
} else {
    header('Location: ../index.php?cadastro=ok');
    exit;

}

