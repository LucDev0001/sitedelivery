<?php
include 'conexao.php';


$titulo = $_POST['titulo'];
$mensagem = $_POST['mensagem'];
$imagem = '';
$ativo = 1; // Sempre criar o anúncio como ativo


$promocoes = $conn->query("SELECT id, nome FROM produtos WHERE categoria_id = (SELECT id FROM categorias WHERE nome = 'Promoção')");


if (!empty($_FILES['imagem']['name'])) {
    $nomeOriginal = basename($_FILES['imagem']['name']);
    $extensao = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION)); // pega a extensão (.jpg, .png, etc)
    $nomeLimpo = preg_replace('/\s+/', '', pathinfo($nomeOriginal, PATHINFO_FILENAME)); // REMOVE ESPAÇOS do nome

    $nomeFinal = uniqid() . '-' . $nomeLimpo . '.' . $extensao; // gera o nome final sem espaços
    move_uploaded_file($_FILES['imagem']['tmp_name'], __DIR__ . '/../anuncios/' . $nomeFinal); // salva fisicamente
    $imagem = 'anuncios/' . $nomeFinal; // salva no banco de dados
}

$produto_id = isset($_POST['produto_id']) ? intval($_POST['produto_id']) : null;

$stmt = $conn->prepare("INSERT INTO anuncios (titulo, mensagem, imagem, produto_id, ativo) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssii", $titulo, $mensagem, $imagem, $produto_id, $ativo);
$stmt->execute();

header("Location: index.php");
exit;
?>