<?php
session_start();
include '../admin/conexao.php';

if (!isset($_SESSION['cliente_id'])) {
  header('Location: ../login_cliente.php');
  exit;
}

$cliente_id = $_SESSION['cliente_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $senha_atual = $_POST['senha_atual'];
  $nova_senha = $_POST['nova_senha'];
  $confirmar_senha = $_POST['confirmar_senha'];

  $res = $conn->query("SELECT senha FROM clientes WHERE id = $cliente_id");
  $cliente = $res->fetch_assoc();

  if (!password_verify($senha_atual, $cliente['senha'])) {
    $erro = 'Senha atual incorreta!';
  } elseif ($nova_senha !== $confirmar_senha) {
    $erro = 'As senhas novas não coincidem!';
  } else {
    $hash = password_hash($nova_senha, PASSWORD_DEFAULT);
    $conn->query("UPDATE clientes SET senha = '$hash' WHERE id = $cliente_id");
    $sucesso = 'Senha alterada com sucesso!';
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Alterar Senha - Fome Burguer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .card {
      width: 100%;
      max-width: 450px;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h4 {
      margin-bottom: 20px;
      font-weight: bold;
      text-align: center;
      color: #d62828;
    }

    .btn {
      width: 100%;
    }

    .btn+.btn {
      margin-top: 10px;
    }
  </style>
</head>

<body>
  <div class="card bg-white">
    <h4>🔐 Alterar Senha</h4>

    <?php if (isset($erro)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <?php if (isset($sucesso)): ?>
      <div class="alert alert-success"><?= htmlspecialchars($sucesso) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-floating mb-3">
        <input type="password" class="form-control" name="senha_atual" placeholder="Senha atual" required>
        <label>Senha atual</label>
      </div>

      <div class="form-floating mb-3">
        <input type="password" class="form-control" name="nova_senha" placeholder="Nova senha" required>
        <label>Nova senha</label>
      </div>

      <div class="form-floating mb-4">
        <input type="password" class="form-control" name="confirmar_senha" placeholder="Confirmar nova senha" required>
        <label>Confirmar nova senha</label>
      </div>

      <button type="submit" class="btn btn-danger">Atualizar Senha</button>
      <a href="perfil.php" class="btn btn-outline-secondary">← Voltar para o Perfil</a>
    </form>
  </div>
</body>

</html>