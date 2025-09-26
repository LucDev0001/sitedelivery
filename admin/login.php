<?php
session_start();
if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
  header("Location: index.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">

  <!-- Web App: Manifesto -->
  <link rel="manifest" href="/manifest.json">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="Fome Burguer Admin">
  <link rel="apple-touch-icon" href="/imagens/LogoLoja.jpg">
  <meta name="theme-color" content="#e53935">
  <title>Login | Fome Burguer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #e9ecef;
      font-family: 'Segoe UI', sans-serif;
    }
    .login-container {
      display: flex;
      min-height: 100vh;
    }
    .login-form {
      background-color: #ffffff;
      padding: 40px;
      width: 100%;
      max-width: 500px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    .image-side {
      flex: 1;
      background-image: url('imagens/capa.jpg');
    
      background-size:cover;
      background-position: center;
      background-repeat: no-repeat;
    }
    .form-control:focus {
      box-shadow: none;
      border-color:rgb(255,0, 0);
    }
    .btn-login {
      background-color:rgb(255, 0, 0);
      border: none;
    }
    .btn-login:hover {
      background-color:rgb(255, 4, 4);
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-form">
      <h2 class="mb-4 text-center fw-bold">Bem-vindo de volta!</h2>
      <p class="text-center text-muted mb-4">Acesse o painel da Fome Burguer</p>
      <form action="verifica_login.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Usuário</label>
          <input type="text" name="usuario" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Senha</label>
          <input type="password" name="senha" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="lembrar">
          <label class="form-check-label" for="lembrar">Lembrar de mim</label>
        </div>
        <button type="submit" class="btn btn-login w-100 text-white">Entrar</button>
      </form>
    </div>
    <div class="image-side d-none d-md-block"></div>
  </div>
</body>
</html>
