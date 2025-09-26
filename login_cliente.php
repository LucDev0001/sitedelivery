<?php
session_start();
if (isset($_SESSION['cliente_id'])) {
  header('Location: cliente/perfil.php');
  exit;
}


?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Fome Burguer</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body,
    html {
      height: 100%;
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background-color: #f7f7f7;
    }

    .container-fluid {
      width: 100%;
      height: 100vh;
      display: flex;
      flex-wrap: wrap;
    }

    .left-side {
      width: 50%;

      color: black;
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      padding: 20px;
      min-height: 300px;
    }

    .left-side img {
      width: 120px;
      height: 120px;
      object-fit: cover;
      background: white;
      padding: 10px;
      border-radius: 50%;
      margin-bottom: 20px;
    }

    .left-side h1 {
      font-size: 2rem;
      font-weight: bold;
      text-align: center;
    }

    .right-side {
      background: #fff;
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 300px;
      padding: 40px 20px;
    }

    .form-box {
      width: 100%;
      max-width: 400px;
    }

    .form-box h2 {
      font-weight: bold;
      margin-bottom: 30px;
      text-align: center;
    }

    .form-control {
      border-radius: 12px;
      background-color: #f5f5f5;
      border: none;
      padding: 15px;
      font-size: 16px;
      margin-bottom: 20px;
      width: 100%;
    }

    .btn-login {
      width: 100%;
      background-color: #000;
      color: #fff;
      border-radius: 12px;
      padding: 14px;
      font-size: 16px;
      font-weight: bold;
      border: none;
      transition: background 0.3s;
    }

    .btn-login:hover {
      background-color: #333;
    }

    .signup-link {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
    }

    .signup-link a {
      color: #000;
      font-weight: bold;
      text-decoration: none;
    }

    .signup-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 767px) {

      .left-side,
      .right-side {
        flex: 100%;
        height: auto;
      }

      .left-side {
        padding: 40px 20px;
      }

      .left-side img {
        width: 90px;
        height: 90px;
      }
    }
  </style>
</head>

<body>


  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'precisa_logar'): ?>
    <script>
      Swal.fire({
        icon: 'info',
        title: 'Faça login',
        text: 'Você precisa estar logado para finalizar o pedido.',
        confirmButtonColor: '#e53935'
      });
    </script>
  <?php endif; ?>




  <div class="container-fluid">
    <div class="left-side">
      <img src="imagens/LogoLoja.jpg" alt="Logo Fome Burguer">
      <h1>Falta pouco para matar sua fome!</h1>
      <?php if (isset($_GET['msg']) && $_GET['msg'] === 'precisa_logar'): ?>
        <script>
          Swal.fire({
            icon: 'info',
            title: 'Faça login',
            text: 'Você precisa estar logado para finalizar o pedido.',
            confirmButtonColor: '#e53935'
          });
        </script>
      <?php endif; ?>

    </div>

    <div class="right-side">
      <div class="form-box">
        <h2>Login</h2>
        <form action="cliente/autentica.php" method="post">
          <input type="hidden" name="redirect" value="<?= $_GET['redirect'] ?? '' ?>">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
          <input type="password" name="senha" class="form-control" placeholder="Senha" required>
          <button type="submit" class="btn-login">Entrar</button>
        </form>


        <div class="signup-link">
          Ainda não tem conta? <a href="cadastro_cliente.php">Cadastre-se</a>
        </div>
      </div>
    </div>
  </div>

</body>

</html>