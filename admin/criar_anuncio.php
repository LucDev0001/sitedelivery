<?php
session_start();
include 'conexao.php';

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header("Location: login.php");
    exit;
}

// Buscar produtos da categoria Promoção
$promocoes = $conn->query("
  SELECT p.id, p.nome 
  FROM produtos p
  INNER JOIN categorias c ON p.categoria_id = c.id
  WHERE c.nome = 'Promoçoes'
  ORDER BY p.nome ASC
");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Criar Anúncio - Fome Burguer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #fff3f3;
            font-family: 'Roboto', sans-serif;
        }

        .form-container {
            width: 90%;
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h3 {
            text-align: center;
            margin-bottom: 25px;
        }

        @media (max-width: 576px) {
            .form-container {
                padding: 20px;
                margin: 20px auto;
            }

            h3 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="form-container">
        <a href="gerenciar_anuncios.php" class="btn btn-outline-danger mb-4">&larr; Voltar </a>

        <h3 class="text-danger">📢 Criar Anúncio Promocional</h3>
        <form action="admin_criar_anuncio.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="titulo">Título do Anúncio</label>
                <input type="text" id="titulo" name="titulo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="mensagem">Mensagem</label>
                <textarea id="mensagem" name="mensagem" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="imagem">Imagem do Anúncio</label>
                <input type="file" id="imagem" name="imagem" class="form-control">
                <small class="form-text text-muted">Recomendado: 800x300px</small>
            </div>
            <div class="mb-3">
                <label for="produto_id">Produto relacionado (Promoção)</label>
                <select id="produto_id" name="produto_id" class="form-select">
                    <option value="">-- Nenhum --</option>
                    <?php while ($promo = $promocoes->fetch_assoc()): ?>
                        <option value="<?= $promo['id'] ?>"><?= htmlspecialchars($promo['nome']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="ativo">Ativo?</label>
                <select id="ativo" name="ativo" class="form-select">
                    <option value="1" selected>Sim</option>
                    <option value="0">Não</option>
                </select>
            </div>
            <button class="btn btn-danger w-100 fw-bold">📤 Publicar Anúncio</button>
        </form>
    </div>

</body>

</html>