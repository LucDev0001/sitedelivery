<?php
session_start();
include '../admin/conexao.php';

if (!isset($_SESSION['cliente_id'])) {
  header('Location: ../login_cliente.php');
  exit;
}

$id = $_SESSION['cliente_id'];
$cliente = $conn->query("SELECT * FROM clientes WHERE id = $id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Meu Perfil - Fome Burguer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
      padding-bottom: 90px;
    }

    .perfil-header {
      background: #d62828;
      color: white;
      padding: 40px 20px;
      text-align: center;
      border-bottom-left-radius: 30px;
      border-bottom-right-radius: 30px;
    }

    .perfil-header h4 {
      font-size: 22px;
      font-weight: bold;
    }

    .perfil-header small {
      font-size: 14px;
      opacity: 0.9;
    }

    .perfil-opcoes {
      margin-top: -25px;
      padding: 20px 15px;
    }

    .perfil-item {
      background: white;
      border-radius: 12px;
      padding: 18px;
      margin-bottom: 15px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      text-decoration: none;
      color: #333;
      font-size: 17px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
      transition: 0.2s;
    }

    .perfil-item:hover {
      background: #f1f1f1;
    }

    .perfil-item i {
      margin-right: 10px;
      color: #d62828;
      font-size: 20px;
    }

    .perfil-item strong {
      font-weight: 600;
    }

    .barra-inferior {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 60px;
      background: #fff;
      border-top: 1px solid #ddd;
      display: flex;
      justify-content: space-around;
      align-items: center;
      z-index: 9999;
    }

    .barra-inferior .nav-item {
      flex: 1;
      text-align: center;
      color: #444;
      font-size: 0.8rem;
      text-decoration: none;
      padding: 6px 0;
    }

    .barra-inferior .nav-item i {
      font-size: 0.8rem;
      display: block;
      margin-bottom: 1px;
    }

    .barra-inferior .nav-item.active {
      color: #d62828;
    }

    .barra-inferior .nav-item:hover {
      background-color: #f7f7f7;
    }
  </style>
</head>

<body>

  <div class="perfil-header">
    <h4><?= htmlspecialchars($cliente['nome']) ?></h4>
    <small><?= htmlspecialchars($cliente['email']) ?></small>
  </div>

  <div class="perfil-opcoes container">
    <a href="alterar_dados.php" class="perfil-item">
      <div><i class="fas fa-user-edit"></i> <strong>Alterar Dados</strong></div>
      <i class="fas fa-chevron-right"></i>
    </a>

    <a href="alterar_senha.php" class="perfil-item">
      <div><i class="fas fa-lock"></i> <strong>Alterar Senha</strong></div>
      <i class="fas fa-chevron-right"></i>
    </a>

    <a href="ajuda.php" class="perfil-item">
      <div><i class="fas fa-question-circle"></i> <strong>Central de Ajuda</strong></div>
      <i class="fas fa-chevron-right"></i>
    </a>



    <a href="deletar_conta.php" class="perfil-item text-danger"
      onclick="return confirm('Tem certeza que deseja excluir sua conta? Esta ação é irreversível!')">
      <div><i class="fas fa-user-times"></i> <strong>Excluir Minha Conta</strong></div>
      <i class="fas fa-chevron-right"></i>
    </a>

    <a href="logout.php" class="perfil-item text-danger">
      <div><i class="fas fa-sign-out-alt"></i> <strong>Sair da Conta</strong></div>
      <i class="fas fa-chevron-right"></i>
    </a>
  </div>

  <nav class="barra-inferior">
    <a href="../index.php" class="nav-item">
      <i class="fas fa-home"></i>
      <span>Início</span>
    </a>

    <a href="pedidos.php" class="nav-item">
      <i class="fas fa-receipt"></i>
      <span>Pedidos</span>
    </a>

    <a href="perfil.php" class="nav-item active">
      <i class="fas fa-user"></i>
      <span>Perfil</span>
    </a>
  </nav>

</body>

</html>