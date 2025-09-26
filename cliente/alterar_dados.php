<?php
session_start();
include '../admin/conexao.php';

if (!isset($_SESSION['cliente_id'])) {
  header('Location: ../login_cliente.php');
  exit;
}

$id = $_SESSION['cliente_id'];
$cliente = $conn->query("SELECT * FROM clientes WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = $conn->real_escape_string($_POST['nome']);
  $email = $conn->real_escape_string($_POST['email']);
  $endereco = $conn->real_escape_string($_POST['endereco']);
  $telefone = $conn->real_escape_string($_POST['telefone']);
  $bairro = $conn->real_escape_string($_POST['bairro']);

  $conn->query("UPDATE clientes SET nome='$nome', email='$email', endereco='$endereco', telefone='$telefone', bairro='$bairro' WHERE id=$id");
  header('Location: perfil.php');
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Alterar Dados - Fome Burguer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
    <h4>✏️ Alterar Dados da Conta</h4>
    <form method="POST">
      <div class="form-floating mb-3">
        <input type="text" class="form-control" name="nome" value="<?= htmlspecialchars($cliente['nome']) ?>" required>
        <label>Nome completo</label>
      </div>
      <div class="form-floating mb-3">
        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($cliente['email']) ?>"
          required>
        <label>Email</label>
      </div>
      <div class="form-floating mb-3">
        <input type="text" class="form-control" name="endereco" value="<?= htmlspecialchars($cliente['endereco']) ?>"
          required>
        <label>Endereço</label>
      </div>
      <div class="form-floating mb-3">
        <select class="form-select" name="bairro" required>
          <option value="">Selecione seu bairro</option>
          <option value="Engenho Novo" <?= $cliente['bairro'] === 'Engenho Novo' ? 'selected' : '' ?>>Engenho Novo</option>
          <option value="Vila Isabel" <?= $cliente['bairro'] === 'Vila Isabel' ? 'selected' : '' ?>>Vila Isabel</option>
          <option value="Tijuca" <?= $cliente['bairro'] === 'Tijuca' ? 'selected' : '' ?>>Tijuca</option>
          <option value="Grajau" <?= $cliente['bairro'] === 'Grajau' ? 'selected' : '' ?>>Grajaú</option>
        </select>
        <label>Bairro</label>
      </div>
      <div class="form-floating mb-4">
        <input type="tel" class="form-control" name="telefone" value="<?= htmlspecialchars($cliente['telefone']) ?>"
          required>
        <label>Telefone</label>
      </div>
      <button type="submit" class="btn btn-danger">Salvar Alterações</button>
      <a href="perfil.php" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
</body>

</html>