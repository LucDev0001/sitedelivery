<?php
session_start();
if (isset($_SESSION['cliente_id'])) {

  header('Location: ../index.php?cadastro=ok');
  exit;

}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro - Fome Burguer</title>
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
      height: 100vh;
      display: flex;
      flex-wrap: wrap;
    }

    .left-side {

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

    .form-control,
    textarea {
      border-radius: 12px;
      background-color: #f5f5f5;
      border: none;
      padding: 15px;
      font-size: 16px;
      margin-bottom: 20px;
      width: 100%;
      resize: none;
    }

    .btn-cadastrar {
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

    .btn-cadastrar:hover {
      background-color: #333;
    }

    .login-link {
      margin-top: 20px;
      text-align: center;
      font-size: 14px;
    }

    .login-link a {
      color: #000;
      font-weight: bold;
      text-decoration: none;
    }

    .login-link a:hover {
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

    .input-box,
    select {
      width: 100%;
      padding: 12px;
      margin: 8px 0 16px;
      display: inline-block;
      border: 1px solid #ccc;
      border-radius: 8px;
      box-sizing: border-box;
      font-size: 16px;
    }

    select {
      background-color: #fff;
      appearance: none;
      -webkit-appearance: none;
      -moz-appearance: none;
      background-image: url('data:image/svg+xml;charset=US-ASCII,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 4 5"><path fill="black" d="M2 0L0 2h4z"/></svg>');
      background-repeat: no-repeat;
      background-position: right 10px center;
      background-size: 10px;
    }
  </style>
</head>

<body>

  <div class="container-fluid">
    <div class="left-side">
      <img src="imagens/LogoLoja.jpg" alt="Logo Fome Burguer">
      <h1>Falta pouco para matar sua fome!</h1>
    </div>

    <div class="right-side">
      <div class="form-box">
        <h2>Cadastro</h2>
        <form action="cliente/processar_cadastro.php" method="post">
          <input type="text" name="nome" class="form-control" placeholder="Nome completo" required>
          <input type="text" name="telefone" class="form-control" placeholder="Telefone" required>
          <input type="email" name="email" class="form-control" placeholder="Email" required>
          <textarea name="endereco" class="form-control" placeholder="Endereço completo" required></textarea>
          <label>Bairro:</label>
          <select name="bairro" required>
            <option value="">Selecione seu bairro</option>
            <option value="Engenho Novo">Engenho Novo</option>
            <option value="Vila Isabel">Vila Isabel</option>
            <option value="Tijuca">Tijuca</option>
            <option value="Grajaú">Grajaú</option>
          </select>

          <input type="text" name="referencia" class="form-control" placeholder="Ponto de Referência (opcional)">
          <input type="password" name="senha" class="form-control" placeholder="Senha" required>
          <button type="submit" class="btn-cadastrar">Cadastrar</button>
        </form>

        <div class="login-link">
          Já tem conta? <a href="login_cliente.php">Entrar</a>
        </div>
      </div>
    </div>
  </div>

</body>

</html>