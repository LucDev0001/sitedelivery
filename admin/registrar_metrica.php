<?php
include 'admin/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['anuncio_id']) && isset($_POST['tipo'])) {
    $anuncio_id = intval($_POST['anuncio_id']);
    $tipo = $_POST['tipo'];

    if ($tipo === 'venda') {
        $conn->query("UPDATE anuncios SET vendas = vendas + 1 WHERE id = $anuncio_id");
        echo "Venda registrada para anúncio $anuncio_id";
    } elseif ($tipo === 'clique') {
        $conn->query("UPDATE anuncios SET cliques = cliques + 1 WHERE id = $anuncio_id");
        echo "Clique registrado para anúncio $anuncio_id";
    } else {
        echo "Tipo inválido.";
    }
} else {
    echo "Parâmetros ausentes.";
}
?>